FROM php:8.2-apache

RUN a2enmod rewrite && \
    docker-php-ext-install mysqli

COPY www/ /var/www/html/

# Flag di root container
RUN echo "UKL2025TKJ{byp4ss_bl4ckl1st_1s_fun}" > /flag.txt && \
    chmod 600 /flag.txt

EXPOSE 80