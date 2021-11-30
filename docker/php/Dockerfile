FROM php:7.1-cli

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN set -eux; \
  apt-get update && apt-get install -y --no-install-recommends  git libzip-dev; \
  docker-php-ext-install zip;

WORKDIR /code

