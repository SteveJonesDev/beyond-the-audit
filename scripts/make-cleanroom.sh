#!/usr/bin/env bash
# Build a clean room for testing the remediation Skill.
#
# A separate folder (default ../beyond-the-audit-cleanroom) with ONLY the broken demo files,
# a fresh one-commit git history, its own wp-env site (port 8910), and the Skill. It has no
# slides, README, fix commits or worked examples, so an agent cannot read the answers.
set -euo pipefail
repo="$(cd "$(dirname "$0")/.." && pwd)"
dest="${1:-$repo/../beyond-the-audit-cleanroom}"

if [ -d "$dest" ]; then
  [ -f "$dest/.cleanroom" ] || { echo "Refusing: $dest exists and is not a clean room."; exit 1; }
  (cd "$dest" && npx --yes @wordpress/env destroy --force >/dev/null 2>&1 || true)
  rm -rf "$dest"
fi
mkdir -p "$dest" && dest="$(cd "$dest" && pwd)"

# The demo files exactly as at the demo-start tag...
git -C "$repo" archive demo-start demo | tar -x -C "$dest"
# ...except the seed plugin, which has later content fixes unrelated to the planted issues.
rm -rf "$dest/demo/plugins/demo-content"
cp -R "$repo/demo/plugins/demo-content" "$dest/demo/plugins/demo-content"

# Environment tooling (no talk material).
mkdir -p "$dest/scripts" "$dest/pro"
cp "$repo/scripts/env-up.sh" "$repo/scripts/mcp-connect.sh" "$dest/scripts/"
cp "$repo/pro/README.md" "$dest/pro/"
cp "$repo"/pro/*.zip "$dest/pro/" 2>/dev/null || echo "note: no Pro zip copied"
cp "$repo/pro/license-key.txt" "$dest/pro/" 2>/dev/null || echo "note: no license key copied"
python3 - "$repo" "$dest" <<'PY'
import json,sys
repo,dest=sys.argv[1:3]
c=json.load(open(f"{repo}/.wp-env.json")); c["port"]=8910; c["testsPort"]=8919
json.dump(c,open(f"{dest}/.wp-env.json","w"),indent=2)
json.dump({"name":"wp-demo-cleanroom","private":True,"scripts":{
  "env:up":"bash scripts/env-up.sh","env:stop":"npx --yes @wordpress/env stop",
  "mcp:connect":"bash scripts/mcp-connect.sh"}},open(f"{dest}/package.json","w"),indent=2)
PY
sed -i '' 's#localhost:8900#localhost:8910#' "$dest/scripts/env-up.sh"
printf 'node_modules/\npro/*\n!pro/README.md\n.wp-env.override.json\n.DS_Store\n.claude/\n' > "$dest/.gitignore"

# The Skill, without anything from the talk.
mkdir -p "$dest/.claude/skills"
cp -R "$repo/skill/wp-a11y-remediation" "$dest/.claude/skills/"

touch "$dest/.cleanroom"; echo ".cleanroom" >> "$dest/.gitignore"
( cd "$dest" && git init -q && git add -A && git -c user.name=cleanroom -c user.email=cleanroom@localhost commit -q -m "Starting point" )
echo "Clean room ready: $dest"
echo "Files in git history: $(git -C "$dest" ls-files | wc -l); commits: $(git -C "$dest" rev-list --count HEAD)"
