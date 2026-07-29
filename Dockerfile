# syntax=docker/dockerfile:1.7
#
# Multi-stage build for the Xicar server.
#
# Final stages (select with --target):
#   web       -> FrankenPHP serving HTTP on :8080
#   queue     -> php artisan queue:work
#   scheduler -> php artisan schedule:work
#   reverb    -> php artisan reverb:start
#
# Notes
# -----
# - BuildKit cache mounts keep Composer / npm / apt caches between builds.
# - Frontend assets are built in their own stage so source-only changes
#   do not invalidate the slow `npm ci` + `vite build` layers.
# - The runtime image contains no Composer / npm / Node tooling and no
#   test or build artefacts that aren't needed at runtime.

# ---------- PHP base ----------
FROM dunglas/frankenphp:1-php8.4-bookworm AS php-base

RUN --mount=type=cache,target=/var/cache/apt,sharing=locked \
    --mount=type=cache,target=/var/lib/apt,sharing=locked \
    apt-get update \
    && apt-get install -y --no-install-recommends curl wget \
    && install-php-extensions \
        bcmath \
        exif \
        gd \
        intl \
        pcntl \
        pdo_mysql \
        pdo_pgsql \
        redis \
        sockets \
        zip

# ---------- Composer dependencies (no dev) ----------
FROM php-base AS vendor

# Set to "true" on beta/staging Coolify builds to include Swagger UI at
# /api/documentation. Production builds should leave this at the default false.
ARG INSTALL_SWAGGER=false

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./

# Install vendor packages without scripts so the source tree is not needed yet.
RUN --mount=type=cache,target=/root/.composer/cache \
    composer install \
        --no-dev \
        --no-interaction \
        --no-progress \
        --no-scripts \
        --prefer-dist \
        --optimize-autoloader \
        --classmap-authoritative

# Bring in the application source and regenerate the classmap against it.
# Without this step the authoritative classmap produced above is frozen against
# an empty `app/` directory (only composer.json/composer.lock were present when
# `composer install` ran), so any class added in `app/` is invisible to the
# runtime and `class_exists()` returns false even when the file is on disk.
COPY . .

# Optionally add l5-swagger for beta images only. It stays in require-dev in the
# repo for local development; this step installs only l5-swagger and its runtime
# dependencies without pulling in other dev tools (PHPUnit, Sail, etc.).
RUN --mount=type=cache,target=/root/.composer/cache \
    if [ "$INSTALL_SWAGGER" = "true" ]; then \
        composer require darkaonline/l5-swagger:"*" \
            --no-update \
            --no-interaction \
            --no-scripts \
            --no-progress && \
        composer update darkaonline/l5-swagger \
            --with-dependencies \
            --no-dev \
            --no-interaction \
            --no-scripts \
            --no-progress \
            --prefer-dist; \
    fi \
    && composer dump-autoload \
        --no-dev \
        --classmap-authoritative \
        --no-interaction \
        --no-scripts

# ---------- Frontend assets (Vite build) ----------
# Wayfinder invokes `php artisan wayfinder:generate` during Vite's build, so
# this stage must contain both Node and the PHP application runtime.
FROM php-base AS frontend

COPY --from=node:22-bookworm-slim /usr/local/ /usr/local/

WORKDIR /app

# Install deps in a layer that only invalidates when the lockfile changes.
COPY package.json package-lock.json ./
RUN --mount=type=cache,target=/root/.npm \
    npm ci --no-audit --no-fund

# Copy the complete Laravel application so Artisan boots with the same files
# as the runtime image. Dockerignore still excludes secrets, uploads, caches,
# Node modules, and generated frontend output.
COPY . .
COPY --from=vendor /app/vendor ./vendor

RUN mkdir -p \
        bootstrap/cache \
        storage/app/private \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
    && npm run build

# ---------- Runtime ----------
FROM php-base AS app-runtime

ARG INSTALL_SWAGGER=false

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=info \
    PORT=8080

WORKDIR /app

# Copy only what runtime needs. Source tree is in one layer, vendor and
# frontend assets come from their own stages.
COPY --from=vendor    /app/vendor           ./vendor
COPY --from=frontend  /app/public/build     ./public/build
COPY                 .                     .

RUN mkdir -p \
        bootstrap/cache \
        storage/api-docs \
        storage/app/private \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/testing \
        storage/framework/views \
        storage/logs \
    && php artisan package:discover --ansi \
    && if [ "$INSTALL_SWAGGER" = "true" ]; then \
        APP_KEY=base64:dGVzdGtleWZvcnN3YWdnZXJidWlsZG9ubHk= \
            php artisan l5-swagger:generate --no-interaction; \
    fi \
    && chown -R www-data:www-data bootstrap/cache storage \
    && chmod +x /app/docker/entrypoint.sh

USER www-data

ENTRYPOINT ["/app/docker/entrypoint.sh"]

# ---------- Targets ----------
FROM app-runtime AS web
COPY Caddyfile /etc/caddy/Caddyfile
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --retries=3 \
    CMD ["curl", "-fsS", "http://localhost:8080/up"]
CMD ["frankenphp", "run"]

FROM app-runtime AS queue
CMD ["php", "artisan", "queue:work", "--sleep=3", "--tries=3", "--timeout=90", "--max-jobs=500", "--max-time=3600"]

FROM app-runtime AS scheduler
CMD ["php", "artisan", "schedule:work"]

FROM app-runtime AS reverb
CMD ["php", "artisan", "reverb:start", "--host=0.0.0.0", "--port=8080"]