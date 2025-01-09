# dependencias php
FROM composer:2.8 AS vendor
ARG INSTALL_DEV=false
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
        $( [ "$INSTALL_DEV" = "true" ] || echo "--no-dev" ) \
        --no-interaction --no-scripts --no-autoloader --prefer-dist \
        --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize \
        $( [ "$INSTALL_DEV" = "true" ] || echo "--no-dev" )

# assets
FROM node:20-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
# tailwind necesita las vistas de jetstream
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

# app
FROM php:8.2-apache

COPY --from=mlocati/php-extension-installer:2.7 /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_pgsql gd zip intl bcmath opcache \
    && a2enmod rewrite \
    && echo 'ServerName localhost' > /etc/apache2/conf-enabled/servername.conf \
    && sed -ri 's#/var/www/html#/var/www/html/public#g' \
        /etc/apache2/sites-available/000-default.conf /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY --from=vendor /app ./
COPY --from=assets /app/public/build ./public/build

RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80

# al arrancar: llave, migraciones, datos demo solo la primera vez y apache
CMD cp -n .env.example .env \
    && (grep -q '^APP_KEY=base64' .env || php artisan key:generate --force) \
    && php artisan migrate --force \
    && (test -f storage/app/.seeded || (php artisan db:seed --force && touch storage/app/.seeded)) \
    && (php artisan storage:link || true) \
    && chown -R www-data:www-data storage bootstrap/cache \
    && exec apache2-foreground
