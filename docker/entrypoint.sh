#!/bin/sh
set -eu

mkdir -p \
    bootstrap/cache \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/testing \
    storage/framework/views \
    storage/logs

if [ ! -e public/storage ]; then
    php artisan storage:link --no-interaction
fi

php artisan optimize:clear --no-interaction

exec "$@"
