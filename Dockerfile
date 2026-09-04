# Etapa 1: instalar dependencias con Composer
FROM composer:2 AS vendor
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist --ignore-platform-reqs

# Etapa 2: imagen final con PHP
FROM php:8.2-cli
WORKDIR /app

RUN apt-get update && apt-get install -y \
    libzip-dev libxml2-dev libonig-dev unzip libcurl4-openssl-dev \
    && docker-php-ext-install mbstring xml zip curl \
    && rm -rf /var/lib/apt/lists/*

COPY --from=vendor /app ./

RUN php artisan config:clear

EXPOSE 10000
CMD touch database/database.sqlite && php artisan config:cache && php artisan route:cache && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}