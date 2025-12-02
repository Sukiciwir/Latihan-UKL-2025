FROM php:8.2-apache

RUN docker-php-ext-install mysqli && \
    a2enmod rewrite && \
    echo "display_errors = On" >> /usr/local/etc/php/php.ini && \
    echo "error_reporting = E_ALL" >> /usr/local/etc/php/php.ini

COPY www/ /var/www/html/

EXPOSE 80