FROM php:8.2-apache

# Buat file-file di luar web root
RUN mkdir -p /secrets /var/www/html/files && \
    echo "root:x:0:0:root:/root:/bin/bash" > /secrets/etc_passwd_sample && \
    echo "UKL2025TKJ{tr4v3rs4l_bl4ckl1st_byp4ss}" > /secrets/flag.txt && \
    chown -R www-data:www-data /var/www/html/files

COPY www/ /var/www/html/

# File contoh di dalam folder files/
RUN echo "Ini file biasa" > /var/www/html/files/welcome.txt && \
    echo "PDF rahasia" > /var/www/html/files/report.pdf

EXPOSE 80