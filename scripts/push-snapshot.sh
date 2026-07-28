#!/usr/bin/env bash
# Mirror-push the snapshot branch to both remotes.
#
#   origin   -> https://github.com/chof64/xicar-server-snapshot.git   (deployable)
#   upstream -> https://github.com/xicar-app/xicar-server              (main remote)
#
# Usage:
#   ./scripts/push-snapshot.sh                # push current snapshot branch
#   BRANCH=feature/foo ./scripts/push-snapshot.sh
#
# Uses --force-with-lease so we only overwrite a remote ref if it matches
# what we last fetched.

set -euo pipefail

BRANCH="${BRANCH:-snapshot}"

if ! git rev-parse --verify "$BRANCH" >/dev/null 2>&1; then
  echo "error: local branch '$BRANCH' does not exist" >&2
  exit 1
fi

for remote in origin upstream; do
  if ! git remote get-url "$remote" >/dev/null 2>&1; then
    echo "error: remote '$remote' is not configured" >&2
    exit 1
  fi
  echo "==> pushing $BRANCH to $remote"
  git push --force-with-lease "${remote}:${BRANCH}" "$BRANCH"
done

echo "==> done. Both remotes now point at:"
git log -1 --oneline "$BRANCH"