FROM php:8.2-apache

RUN docker-php-ext-install mysqli && \
    a2enmod rewrite && \
    apt-get update && apt-get install -y sqlite3 libsqlite3-dev && \
    docker-php-ext-install pdo_sqlite

COPY www /var/www/html/

# Buat database SQLite
RUN mkdir /data && \
    sqlite3 /data/guestbook.db < /init.sql && \
    chown -R www-data:www-data /data

# Flag di root container
RUN echo "UKL2025TKJ{st0r3d_xss_1s_d4ng3r0us}" > /flag.txt && \
    chmod 600 /flag.txt

VOLUME /data
EXPOSE 80