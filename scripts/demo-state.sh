#!/usr/bin/env bash
# Switch the demo site between the broken starting point and the fixed result.
#   scripts/demo-state.sh start   -> harbor-child as on main (broken), and the About page reset
#   scripts/demo-state.sh fixed   -> harbor-child with every fix from the 'fixed' branch
#   scripts/demo-state.sh content -> only the About page, back to its seeded state
# Run it from the main branch. Both 'start' and 'fixed' DISCARD edits in the child theme folder.
# wp-env mounts the folder, so the running site changes immediately.
set -euo pipefail
cd "$(dirname "$0")/.."
path=demo/themes/harbor-child

require_main() {
  local branch
  branch=$(git branch --show-current)
  if [ "$branch" != "main" ]; then
    echo "Run this from the main branch (you are on '$branch')."; exit 1
  fi
}

reset_content() {
  if npx --yes @wordpress/env run cli wp eval-file wp-content/plugins/demo-content/reset-about.php; then
    echo "About page is back to its seeded state. Run a Full Site Scan so the stored results match."
  else
    echo "Could not reset the About page. Is the site running? (npm run env:up)"; return 1
  fi
}

case "${1:-}" in
  start)
    require_main
    git reset -q HEAD -- "$path"
    git checkout -q HEAD -- "$path"
    git clean -fdq -- "$path"            # drop files added by the fixes
    echo "harbor-child is back to the broken start (main)."
    reset_content
    ;;
  fixed)
    require_main
    git checkout -q fixed -- "$path"
    git reset -q HEAD -- "$path"         # leave the fixes as plain edits, not staged
    echo "harbor-child has every fix from the 'fixed' branch. 'start' goes back."
    ;;
  content)
    reset_content
    ;;
  *) echo "usage: $0 start|fixed|content"; exit 1 ;;
esac
