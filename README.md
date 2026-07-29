# xicar-server-snapshot

chuchu

This repository is a deployment-friendly mirror of `xicar-app/xicar-server`.
The original upstream cannot be forked and we don't control it, so we keep a
deployable copy here on the `snapshot` branch and mirror-push it back to the
main remote.

## Remotes

| Name      | URL                                                       | Purpose                                                            |
| --------- | --------------------------------------------------------- | ------------------------------------------------------------------ |
| `origin`  | `https://github.com/chof64/xicar-server-snapshot.git`     | Deployable copy (Coolify pulls from here). Default branch: `snapshot`. |
| `upstream`| `https://github.com/xicar-app/xicar-server`               | Main remote (mirror target). Default branch: `production`.         |

## Branches

| Branch      | Tracked at       | Notes                                                   |
| ----------- | ---------------- | ------------------------------------------------------- |
| `main`      | `origin/main`    | Local mirror of upstream `main`. Not deployed.          |
| `snapshot`  | `origin/snapshot`| **Deploy branch.** Pushed to both remotes, used by Coolify. |

## Day-to-day workflow

1. Make changes on `snapshot` and commit.
2. Push to both remotes with one command:
   ```bash
   ./scripts/push-snapshot.sh
   ```
   This runs `git push --force-with-lease` to `origin` then `upstream` so
   Coolify and the main remote stay in sync.

To push a different branch (e.g. while testing):
```bash
BRANCH=feature/foo ./scripts/push-snapshot.sh
```

## First-time setup on a fresh clone

```bash
git clone https://github.com/chof64/xicar-server-snapshot.git
cd xicar-server-snapshot
git remote add upstream https://github.com/xicar-app/xicar-server.git
git fetch upstream
```

## Why `--force-with-lease`?

`snapshot` may diverge from upstream as we land Coolify / deployment changes
locally before they are accepted upstream. `--force-with-lease` refuses to
overwrite a remote ref if it has moved since we last fetched, so we never
clobber someone else's work without noticing.