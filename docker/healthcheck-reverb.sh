#!/bin/sh
set -eu

# Reverb ships a native GET /up endpoint (see laravel/reverb HealthCheckController).
port="${REVERB_SERVER_PORT:-8080}"
path="${REVERB_SERVER_PATH:-}"

if [ -n "$path" ] && [ "${path#/}" = "$path" ]; then
    path="/${path}"
fi

curl -fsS "http://127.0.0.1:${port}${path}/up" >/dev/null
