FROM php:8.2-apache

# Buat flag
RUN echo "UKL2025TKJ{t3mpl4t3_inj3cti0n_rce}" > /var/www/html/flag.txt && \
    chmod 644 /var/www/html/flag.txt

COPY www/ /var/www/html/
EXPOSE 80