FROM php:8.2-apache

RUN docker-php-ext-install mysqli && \
    a2enmod rewrite

COPY www/ /var/www/html/

# Install MariaDB client and setup initialization
RUN apt-get update && apt-get install -y mariadb-client

# Create flag
RUN echo "UKL2025TKJ{sql1_inj3cti0n_cl4ss1c}" > /flag.txt && chmod 600 /flag.txt

EXPOSE 80