FROM php:8.2-apache

# Install mysqli jika nanti mau ditambah fitur
RUN docker-php-ext-install mysqli && a2enmod rewrite

COPY www /var/www/html/

# Flag di root container (hanya root bisa baca)
RUN echo "UKL2025TKJ{refl3ct3d_1s_e4sy_r1ght?}" > /flag.txt && \
    chmod 600 /flag.txt

EXPOSE 80