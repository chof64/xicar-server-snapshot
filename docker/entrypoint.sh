#!/bin/sh
set -eu

# Storage directories are created during the image build. Here we only need
# the symlink for `public/storage` -> `storage/app/public` and then exec the
# container's main process.
if [ ! -e public/storage ]; then
    php artisan storage:link --no-interaction
fi

exec "$@"