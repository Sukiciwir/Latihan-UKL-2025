FROM php:8.2-apache

RUN docker-php-ext-install mysqli && \
    a2enmod rewrite

COPY www/ /var/www/html/

# Setup database
RUN apt-get update && apt-get install -y mariadb-client && \
    echo "CREATE DATABASE IF NOT EXISTS ukl2025;" > /init.sql && \
    echo "USE ukl2025;" >> /init.sql && \
    cat /var/www/html/init.sql >> /init.sql

# Flag di root container
RUN echo "UKL2025TKJ{sql1_inj3cti0n_cl4ss1c}" > /flag.txt && chmod 600 /flag.txt

EXPOSE 80