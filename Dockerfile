FROM composer:2 AS composer
FROM php:8.3-fpm-alpine

RUN apk add --no-cache $PHPIZE_DEPS postgresql-dev linux-headers oniguruma-dev libxml2-dev \
    && docker-php-ext-install pdo_pgsql opcache pcntl mbstring xml \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del $PHPIZE_DEPS

COPY --from=composer /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY --chown=www-data:www-data . .
RUN if [ -f composer.lock ]; then composer install --no-interaction --prefer-dist --no-progress; fi
USER www-data
CMD ["php-fpm"]
