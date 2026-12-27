FROM php:8.5.14-apache

RUN pecl install xdebug-3.5.3 \
 && docker-php-ext-enable xdebug

COPY xdebug.ini /usr/local/etc/php/conf.d/
