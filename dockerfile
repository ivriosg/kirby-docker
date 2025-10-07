FROM php:8.2-fpm-alpine

RUN apk add --no-cache git unzip libpng libpng-dev libjpeg-turbo-dev icu-dev oniguruma-dev libzip-dev \
  && docker-php-ext-configure gd --with-jpeg \
  && docker-php-ext-install -j$(nproc) gd intl mbstring zip opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www