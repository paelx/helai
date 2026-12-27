FROM php:8.4-apache

RUN docker-php-ext-install mysqli \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
