#!/bin/sh
set -eu

# Run database migrations before the web process starts.
#
# Why this runs here:
#   - Coolify only restarts containers on image change. A schema drift between
#     the new image and an old database produces 500s on the first request, so
#     we migrate as part of web container start instead of relying on Coolify's
#     Post-Deployment hook.
#   - Queue and reverb workers skip migrations; only the web role needs them.
#   - Override with RUN_MIGRATIONS=true|false, or CONSOLE_MIGRATIONS=false
#     for one-off shells (`docker exec ... sh`).
case "$1" in
    frankenphp) ;;
    *) exec "$@" ;;
esac

if [ "${CONSOLE_MIGRATIONS:-}" = "false" ]; then
    exec "$@"
fi

if [ "${RUN_MIGRATIONS:-true}" != "true" ]; then
    exec "$@"
fi

php artisan migrate --force --no-interaction

exec "$@"
