# syntax=docker/dockerfile:1.7

FROM dunglas/frankenphp:1-php8.4-bookworm AS php-base

RUN install-php-extensions \
    bcmath \
    exif \
    gd \
    grpc \
    intl \
    pcntl \
    pdo_mysql \
    pdo_pgsql \
    redis \
    sockets \
    zip

FROM php-base AS vendor

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./
RUN --mount=type=cache,target=/tmp/cache \
    composer install \
        --no-dev \
        --no-interaction \
        --no-progress \
        --no-scripts \
        --prefer-dist \
        --optimize-autoloader

FROM php-base AS builder

COPY --from=node:22-bookworm-slim /usr/local/ /usr/local/

WORKDIR /app

COPY . .
COPY --from=vendor /app/vendor ./vendor

RUN mkdir -p \
        bootstrap/cache \
        storage/app/private \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/testing \
        storage/framework/views \
        storage/logs \
    && php artisan package:discover --ansi
RUN --mount=type=cache,target=/root/.npm \
    npm ci \
    && npm run build \
    && rm -rf node_modules

FROM php-base AS app-runtime

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=info \
    PORT=8080 \
    SERVER_NAME=:8080

WORKDIR /app

COPY --from=builder --chown=www-data:www-data /app /app
COPY Caddyfile /etc/caddy/Caddyfile

RUN chown -R www-data:www-data bootstrap/cache storage \
    && chmod +x /app/docker/entrypoint.sh

USER www-data

EXPOSE 8080

ENTRYPOINT ["/app/docker/entrypoint.sh"]

FROM app-runtime AS web
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]

FROM app-runtime AS queue
CMD ["php", "artisan", "queue:work", "--sleep=3", "--tries=3", "--timeout=90", "--max-jobs=500", "--max-time=3600"]

FROM app-runtime AS scheduler
CMD ["php", "artisan", "schedule:work"]

FROM app-runtime AS reverb
CMD ["php", "artisan", "reverb:start", "--host=0.0.0.0", "--port=8080"]
