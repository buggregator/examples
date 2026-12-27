FROM php:8.5.14-apache

RUN pecl install opentelemetry-1.5.0 \
 && docker-php-ext-enable opentelemetry \
 && a2enmod rewrite \
 && sed -i 's#/var/www/html#/var/www/html/public#' /etc/apache2/sites-available/000-default.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN apt-get update && apt-get install -y --no-install-recommends unzip && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY composer.* ./
RUN composer install --no-dev --no-interaction --optimize-autoloader
COPY public public
