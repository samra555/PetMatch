FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    $PHPIZE_DEPS \
    postgresql-dev \
    libzip-dev \
    oniguruma-dev \
    openssl \
    && docker-php-ext-install pdo pdo_pgsql zip

RUN pecl install redis && docker-php-ext-enable redis

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY php.ini /usr/local/etc/php/conf.d/custom.ini
# Dev-переопределения: отключает OPcache, включает вывод ошибок
COPY php-dev.ini /usr/local/etc/php/conf.d/zz-dev.ini

WORKDIR /var/www/html
