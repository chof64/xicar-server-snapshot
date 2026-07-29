# Docker build

The Xicar server ships as a single multi-stage Dockerfile with three
Coolify build targets (web, queue, reverb). BuildKit is required (it ships
with Docker 23+).

Deploy path: push to the `snapshot` branch → Coolify builds from this
Dockerfile → three containers (web, queue, reverb).

Coolify does **not** support custom start commands, so each service uses a
different Docker **build target** (`--target`).

## Coolify services

| Service | Build target | Process | Port | Health check |
| ------- | ------------ | ------- | ---- | ------------ |
| web | `web` | `frankenphp run` | `8080` | `GET /up` (Laravel) |
| queue | `queue` | `php artisan queue:work` | — | `pgrep` worker process |
| reverb | `reverb` | `php artisan reverb:start` | `8080` | `GET /up` (Reverb) |

In Coolify, set **Docker Build Target** (or equivalent) on each service:

- Web service → `web`
- Queue service → `queue`
- Reverb service → `reverb`

Do **not** run a scheduler container until scheduled tasks are defined in
`routes/console.php` or `bootstrap/app.php` `->withSchedule()`.

### Environment variables

- Shared runtime env from Coolify secrets (same keys as `.env.example`).
- `RUN_MIGRATIONS=true` on **web only**; `false` on queue and reverb (optional
  safeguard — workers already skip migrations via the entrypoint).
- `VITE_REVERB_*` / `REVERB_*` as **Docker build-time** env vars if compiled
  assets must point at production WebSocket URLs (baked in during `npm run build`).

Swagger UI is available at `/api/documentation`. The OpenAPI spec is generated
once during the image build (see the `app-runtime` stage in the Dockerfile).

## Build stages

```
php-base    dunglas/frankenphp:1-php8.4-bookworm + PHP extensions
  ├── vendor     composer install --no-dev --optimize-autoloader --classmap-authoritative
  ├── frontend   npm ci + vite build (separate, source-only layer invalidation)
  └── app-runtime   shared runtime base (vendor + assets + source)
        ├── web      frankenphp + Caddyfile + healthcheck (/up)
        ├── queue    queue:work + healthcheck (process)
        └── reverb   reverb:start on :8080 + healthcheck (/up)
```

### Why split `frontend` from `vendor`

Vite / `npm run build` is the slowest step in a typical build (30–60s on a
warm cache, several minutes from cold). Putting it in its own stage with
its own COPY order means:

- `package.json` / `package-lock.json` change → only `npm ci` reruns
- JS / Vue / CSS change → only the build layer reruns (`npm ci` is cached)
- PHP-only change → Vite build is fully skipped

The runtime image never sees Node, npm, Composer, or the build artefacts
that it doesn't need at runtime.

## Caching

Three BuildKit cache mounts keep rebuilds fast:

- `/var/cache/apt` and `/var/lib/apt` — apt package cache (in `php-base`)
- `/root/.composer/cache` — Composer download cache (in `vendor`)
- `/root/.npm` — npm cache (in `frontend`)

Without these, every build re-downloads hundreds of MB. Coolify rebuilds each
service separately on deploy; layer cache on the server speeds up subsequent
builds after the first service finishes.

## Health checks

Each Coolify target defines a `HEALTHCHECK` in the Dockerfile. Coolify runs
these inside the container (curl/wget/pgrep must be present — they are installed
in the `php-base` stage).

| Target | Script / probe | What it verifies |
| ------ | ---------------- | ---------------- |
| `web` | `curl http://localhost:8080/up` | FrankenPHP + Laravel boot |
| `queue` | `docker/healthcheck-queue.sh` | `queue:work` process is alive |
| `reverb` | `docker/healthcheck-reverb.sh` | Reverb HTTP server responds on `/up` |

**Queue:** Laravel does not ship a `queue:status` command (unlike Horizon's
`horizon:status`). The queue check confirms the worker process is running; it
does not prove Redis connectivity or job throughput. For deeper monitoring, use
`php artisan queue:monitor` on a schedule or an external APM.

**Reverb:** Reverb exposes its own `GET /up` route (not Laravel's `/up`). The
script honours `REVERB_SERVER_PORT` and `REVERB_SERVER_PATH` if you change them.

Enable health checks in Coolify per service, or rely on the Dockerfile
`HEALTHCHECK` (Dockerfile takes precedence when both are set).

## Local development

Day-to-day development uses `composer dev` (PHP server + queue listener +
Vite). To smoke-test a target locally:

```bash
docker build --target web -t xicar-server:web .
docker run --rm -p 8080:8080 --env-file .env xicar-server:web
```

## Adding a new PHP extension

Edit the `install-php-extensions` list in the `php-base` stage. All three
targets inherit it via `app-runtime`.

## Layer debugging

```bash
docker build --progress=plain --target web -t xicar-server:web . 2>&1 | less
docker history xicar-server:web
```

## Common pitfalls

- **Wrong build target.** Queue/reverb will not start correctly if built with
  `--target web` (or vice versa). Match the target to the Coolify service role.
- **Forgetting to set `DOCKER_BUILDKIT=1`.** Without BuildKit the cache
  mounts are silently ignored and you lose most of the speed-up. Docker
  23+ enables it by default.
- **Mounting `.env` into the image.** It is excluded via `.dockerignore`;
  values reach the container at runtime through Coolify env/secrets.
- **Migrations on workers.** Only the web target runs migrations on start
  (`frankenphp` in the entrypoint). Queue and reverb targets skip them.

## Firebase Admin credentials (FCM)

`FIREBASE_CREDENTIALS` is the single credential input for the server-side
Firebase Admin SDK. Kreait accepts either a filesystem path or the raw
minified contents of the service-account JSON file on a single line (the
value must start with `{` for the package to detect the JSON form).

Recommended production setup: paste the minified service-account JSON
directly into `FIREBASE_CREDENTIALS` in Coolify and remove any
`/app/storage/app/firebase-auth.json` volume mount. No Docker, PHP, or
entrypoint changes are required for the JSON form.
