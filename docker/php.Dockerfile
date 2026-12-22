FROM php:8.4-cli-alpine
RUN apk add --no-cache libpq git unzip \
 && apk add --no-cache --virtual .build libpq-dev \
 && docker-php-ext-install pdo_pgsql \
 && apk del .build
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
