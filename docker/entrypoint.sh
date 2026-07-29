#!/bin/sh
set -eu

# User uploads go to S3 (see FILESYSTEM_DISK in .env), so the app does not
# need the `public/storage` -> `storage/app/public` symlink that
# `php artisan storage:link` would create. Skipping it avoids the
# `symlink(): Permission denied` error at container start.
exec "$@"