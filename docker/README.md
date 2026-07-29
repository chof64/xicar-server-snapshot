# Docker build

The Xicar server ships as a single multi-stage Dockerfile that produces four
runtime targets, one per Laravel process. BuildKit is required (it ships with
Docker 23+).

## Targets

| Target       | Process                              | Default port |
| ------------ | ------------------------------------ | ------------ |
| `web`        | `frankenphp run` (Caddyfile)         | `8080`       |
| `queue`      | `php artisan queue:work`             | —            |
| `scheduler`  | `php artisan schedule:work`          | —            |
| `reverb`     | `php artisan reverb:start`           | `8081`       |

In production Coolify builds each role from the same Dockerfile via
`--target web`, `--target queue`, etc. Locally the reference Compose file
`docker-compose.coolify.yml` brings the whole stack up with one command.

### Swagger UI (beta only)

`l5-swagger` lives in `composer.json` `require-dev` for local development.
Production images use `composer install --no-dev`, so Swagger is excluded by
default.

For **beta/staging** deployments, set this Docker build argument in Coolify:

```
INSTALL_SWAGGER=true
```

| Environment | Build arg           | `/api/documentation` |
| ----------- | ------------------- | -------------------- |
| Production  | (unset / `false`)   | Not available        |
| Beta        | `INSTALL_SWAGGER=true` | Available         |

The OpenAPI spec (`storage/api-docs/api-docs.json`) is not baked into the
image (it is gitignored and listed in `.dockerignore`). Beta images generate
it at build time and again on each web container start so `/docs?api-docs.json`
is always available to Swagger UI.

Local beta emulation (already set in `docker-compose.coolify.yml`):

```bash
docker compose -f docker-compose.coolify.yml up --build
```

Manual prod-like build (no Swagger):

```bash
docker build --target web -t xicar-server:web .
```

Manual beta build (with Swagger):

```bash
docker build --build-arg INSTALL_SWAGGER=true --target web -t xicar-server:web .
```

## Build stages

```
php-base    dunglas/frankenphp:1-php8.4-bookworm + PHP extensions
  ├── vendor     composer install --no-dev --optimize-autoloader --classmap-authoritative
  ├── frontend   npm ci + vite build (separate, source-only layer invalidation)
  └── app-runtime
        ├── web
        ├── queue
        ├── scheduler
        └── reverb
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

Without these, every build re-downloads hundreds of MB.

## Local development

```bash
# Build all four targets and start them
docker compose -f docker-compose.coolify.yml up --build

# Rebuild only the web target after a PHP change
docker build --target web -t xicar-server:web .

# Smoke-test the image directly
docker run --rm -p 8080:8080 --env-file .env.coolify xicar-server:web
```

## Adding a new PHP extension

Edit the `install-php-extensions` list in the `php-base` stage. All four
runtime targets inherit it, so one edit covers all roles.

## Layer debugging

```bash
# See which lines invalidate which layers
docker build --progress=plain -t xicar-server:web . 2>&1 | less

# Inspect a single layer
docker history xicar-server:web
```

## Common pitfalls

- **Forgetting to set `DOCKER_BUILDKIT=1`.** Without BuildKit the cache
  mounts are silently ignored and you lose most of the speed-up. Docker
  23+ enables it by default.
- **Mounting `.env.coolify` into the image.** It is excluded via
  `.dockerignore`; values reach the container at runtime through Coolify
  or `env_file:`.
- **Re-running `composer install` inside the `app-runtime` stage.** The
  vendor tree is COPYed from the `vendor` stage and not reinstalled, which
  keeps Composer out of the runtime image entirely.

## Firebase Admin credentials (FCM)

`FIREBASE_CREDENTIALS` is the single credential input for the server-side
Firebase Admin SDK. Kreait accepts either a filesystem path or the raw
minified contents of the service-account JSON file on a single line (the
value must start with `{` for the package to detect the JSON form).

Recommended production setup: paste the minified service-account JSON
directly into `FIREBASE_CREDENTIALS` in Coolify and remove any
`/app/storage/app/firebase-auth.json` volume mount. No Docker, PHP, or
entrypoint changes are required for the JSON form.