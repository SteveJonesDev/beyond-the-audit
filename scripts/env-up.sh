#!/usr/bin/env bash
# Start the demo site. Adds Accessibility Checker Pro when pro/*.zip exists.
set -euo pipefail
cd "$(dirname "$0")/.."

rm -f .wp-env.override.json
zip=$(ls pro/*.zip 2>/dev/null | head -1 || true)

if [ -n "$zip" ]; then
  rm -rf pro/unpacked && mkdir -p pro/unpacked
  unzip -q "$zip" -d pro/unpacked
  dir=$(find pro/unpacked -mindepth 1 -maxdepth 1 -type d | head -1)
  slug=$(basename "$dir")
  cat > .wp-env.override.json <<JSON
{ "plugins": [
  "https://downloads.wordpress.org/plugin/accessibility-checker.latest-stable.zip",
  "./demo/plugins/demo-content",
  "./demo/plugins/tidewatch-signup",
  "./pro/unpacked/$slug"
] }
JSON
  echo "Pro plugin found: $slug"
else
  echo "No pro/*.zip found: starting with the free plugin only."
fi

npx --yes @wordpress/env start --update
echo "Site: http://localhost:8900  (admin: admin / password)"
