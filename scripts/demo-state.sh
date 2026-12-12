#!/usr/bin/env bash
# Switch the child theme between the broken starting point and the fixed result.
#   scripts/demo-state.sh start   -> harbor-child exactly as at the demo-start tag
#   scripts/demo-state.sh fixed   -> harbor-child as committed on this branch (discards live edits)
# wp-env mounts the folder, so the running site changes immediately.
set -euo pipefail
cd "$(dirname "$0")/.."
path=demo/themes/harbor-child

case "${1:-}" in
  start)
    if [ -n "$(git status --porcelain -- $path)" ]; then
      echo "Uncommitted changes in $path. Run '$0 fixed' first (this discards them)."; exit 1
    fi
    rm -rf "$path"
    git checkout demo-start -- "$path"
    echo "harbor-child is now at demo-start (broken). Staged in git; run '$0 fixed' to go back."
    ;;
  fixed)
    git reset -q HEAD -- "$path" || true
    rm -rf "$path"
    git checkout HEAD -- "$path"
    echo "harbor-child is back to the committed fixed state."
    ;;
  *) echo "usage: $0 start|fixed"; exit 1 ;;
esac
