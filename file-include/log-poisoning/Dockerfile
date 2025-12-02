FROM php:8.2-apache

# Buat folder logs & flag
RUN mkdir -p /var/www/html/logs /var/www/html/admin && \
    touch /var/www/html/logs/access.log && \
    chown -R www-data:www-data /var/www/html/logs && \
    echo "UKL2025TKJ{l0g_p01s0n1ng_2_lf1}" > /var/www/html/admin/flag.txt && \
    chmod 644 /var/www/html/admin/flag.txt

# Custom Apache log ke folder kita
RUN sed -i 's|CustomLog.*|CustomLog /var/www/html/logs/access.log combined|' /etc/apache2/conf-enabled/security.conf

COPY www/ /var/www/html/
EXPOSE 80