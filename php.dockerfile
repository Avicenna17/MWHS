ARG PHP_VERSION=8.2
FROM php:${PHP_VERSION}-fpm-alpine

ARG UID=1000
ARG GID=1000

WORKDIR /var/www/html

RUN mkdir -p /var/www/html

RUN delgroup dialout || true

RUN addgroup -g ${GID} --system application \
  && adduser -G application --system -D -s /bin/sh -u ${UID} application

RUN sed -i "s/user = www-data/user = application/g" /usr/local/etc/php-fpm.d/www.conf \
  && sed -i "s/group = www-data/group = application/g" /usr/local/etc/php-fpm.d/www.conf \
  && echo "php_admin_flag[log_errors] = on" >> /usr/local/etc/php-fpm.d/www.conf

# --- OS deps (dipisah biar tidak “ketelan”)
RUN apk add --no-cache \
  nodejs npm \
  icu-dev \
  zip libzip-dev \
  freetype-dev libjpeg-turbo-dev libpng-dev

# --- PHP extensions (dipisah, biar pasti muncul di build log)
RUN docker-php-ext-install -j$(nproc) opcache
RUN docker-php-ext-enable opcache

RUN docker-php-ext-install -j$(nproc) pdo pdo_mysql mysqli

RUN docker-php-ext-configure zip
RUN docker-php-ext-install -j$(nproc) zip

RUN docker-php-ext-configure exif
RUN docker-php-ext-install -j$(nproc) exif

RUN docker-php-ext-configure intl
RUN docker-php-ext-install -j$(nproc) intl

RUN docker-php-ext-configure gd --with-freetype --with-jpeg
RUN docker-php-ext-install -j$(nproc) gd

# Composer
COPY --from=composer:lts /usr/bin/composer /usr/bin/composer

USER ${UID}:${GID}

CMD ["php-fpm", "-y", "/usr/local/etc/php-fpm.conf", "-R"]
