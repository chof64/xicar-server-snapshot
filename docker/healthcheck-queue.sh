#!/bin/sh
set -eu

# Queue workers have no HTTP port. Verify the worker process is still running.
if pgrep -f 'artisan queue:work' >/dev/null 2>&1; then
    exit 0
fi

exit 1
