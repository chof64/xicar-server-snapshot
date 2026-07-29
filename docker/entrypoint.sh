#!/bin/sh
set -eu

# Run database migrations before handing off to the main process.
#
# Why this runs here:
#   - Coolify builds each target (web/queue/scheduler/reverb) from the same
#     image but only restarts containers on image change. A schema drift
#     between the new image and an old database produces 500s on the first
#     request, so we migrate as part of every container start instead of
#     relying on Coolify's Post-Deployment hook.
#   - Parallel migration attempts across containers are serialised at the
#     database level by Laravel's `migrations` table (SELECT ... FOR UPDATE
#     on the migrations row + per-batch transaction).
#   - Skip with `CONSOLE_MIGRATIONS=false` for read-only replicas or
#     one-off shells (`docker exec ... sh`).
case "$1" in
    frankenphp|queue:work|schedule:work|reverb:start) ;;
    *) exec "$@" ;;
esac

if [ "${CONSOLE_MIGRATIONS:-true}" = "false" ]; then
    exec "$@"
fi

php artisan migrate --force --no-interaction

# l5-swagger is optional (beta images only). The generated spec is gitignored
# and excluded from the image via .dockerignore, so regenerate it on web boot.
if [ "$1" = "frankenphp" ] && [ -d vendor/darkaonline/l5-swagger ]; then
    mkdir -p storage/api-docs
    php artisan l5-swagger:generate --no-interaction
fi

exec "$@"
