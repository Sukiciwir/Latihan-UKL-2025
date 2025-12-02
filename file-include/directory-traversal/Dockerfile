FROM php:8.2-apache

# Buat flag di luar web root
RUN mkdir -p /var/www/html/files && \
    echo "root:x:0:0:root:/root:/bin/bash" > /etc_passwd_sample && \
    echo "UKL2025TKJ{d1r3ct0ry_tr4v3rs4l_4tt4ck}" > /flag.txt && \
    chown -R www-data:www-data /var/www/html/files

COPY www/ /var/www/html/

# File contoh di dalam folder files/
RUN echo "Ini file biasa" > /var/www/html/files/doc1.txt && \
    echo "Ini contoh dokumen 2" > /var/www/html/files/doc2.txt && \
    echo "readme penting" > /var/www/html/files/readme.txt

EXPOSE 80

# Set permissions
RUN chmod 644 /flag.txt && \
    chmod 644 /etc_passwd_sample