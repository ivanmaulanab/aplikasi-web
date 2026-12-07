FROM node:22-bookworm-slim AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund

COPY resources ./resources
COPY public ./public
COPY vite.config.js ./
RUN npm run build

FROM serversideup/php:8.4-fpm-nginx

USER root

RUN install-php-extensions gd

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

COPY --chown=www-data:www-data . .
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build
COPY custom-php.ini /usr/local/etc/php/conf.d/zz-custom.ini

RUN composer dump-autoload --no-dev --no-interaction --optimize \
    && mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data vendor storage bootstrap/cache

ENV SSL_MODE=off \
    AUTORUN_ENABLED=true \
    PHP_OPCACHE_ENABLE=1

USER www-data

EXPOSE 8080
