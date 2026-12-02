# Apache + PHP 8.2 (equivalente ao XAMPP 8.2)
FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libfreetype6-dev libjpeg62-turbo-dev libpng-dev libwebp-dev \
        libzip-dev zlib1g-dev libonig-dev libcurl4-openssl-dev libicu-dev unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" gd mysqli pdo_mysql zip mbstring curl intl exif \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY php.ini /usr/local/etc/php/conf.d/zz-cmg.ini
COPY apache-cmg.conf /etc/apache2/conf-enabled/cmg.conf

WORKDIR /var/www/html
