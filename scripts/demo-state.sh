#!/usr/bin/env bash
# Switch the child theme between the broken starting point and the fixed result.
#   scripts/demo-state.sh start   -> harbor-child exactly as at the demo-start tag
#   scripts/demo-state.sh fixed   -> harbor-child as committed on this branch (discards live edits)
#   scripts/demo-state.sh content -> About page back to its seeded state (file-name alt text on both images)
# 'start' also resets the About page, so one command puts the whole site back at the starting point.
# wp-env mounts the folder, so the running site changes immediately.
# The folder is emptied, not removed: it is a Docker mount point.
set -euo pipefail
cd "$(dirname "$0")/.."
path=demo/themes/harbor-child

reset_content() {
  if npx --yes @wordpress/env run cli wp eval-file wp-content/plugins/demo-content/reset-about.php; then
    echo "About page is back to its seeded state. Run a Full Site Scan so the stored results match."
  else
    echo "Could not reset the About page. Is the site running? (npm run env:up)"; return 1
  fi
}

case "${1:-}" in
  start)
    if [ -n "$(git status --porcelain -- $path)" ]; then
      echo "Uncommitted changes in $path. Run '$0 fixed' first (this discards them)."; exit 1
    fi
    find "$path" -mindepth 1 -delete   # empty it; the folder itself is a mount point
    git checkout demo-start -- "$path"
    echo "harbor-child is now at demo-start (broken). Staged in git; run '$0 fixed' to go back."
    reset_content
    ;;
  fixed)
    git reset -q HEAD -- "$path" || true
    find "$path" -mindepth 1 -delete   # empty it; the folder itself is a mount point
    git checkout HEAD -- "$path"
    echo "harbor-child is back to the committed fixed state."
    ;;
  content)
    reset_content
    ;;
  *) echo "usage: $0 start|fixed|content"; exit 1 ;;
esac
