FROM php:8.2-apache

RUN docker-php-ext-install mysqli && \
    a2enmod rewrite && \
    apt-get update && apt-get install -y sqlite3 libsqlite3-dev curl && \
    docker-php-ext-install pdo_sqlite

COPY www /var/www/html/

COPY init.sql /init.sql

# Buat database SQLite
RUN mkdir /data && \
    sqlite3 /data/guestbook.db < /init.sql && \
    chown -R www-data:www-data /data

# Flag di root container
RUN echo "UKL2025TKJ{st0r3d_xss_1s_d4ng3r0us}" > /flag.txt && \
    chmod 600 /flag.txt

# Create admin bot script
RUN echo '#!/bin/bash\nwhile true; do\n  curl -s -A "Mozilla/5.0 (UKL2025-Admin-Bot) Chrome/91.0.4472.124" http://localhost/ || true\n  sleep 30\ndone' > /admin_bot.sh && \
    chmod +x /admin_bot.sh

# Create entrypoint to start both Apache and admin bot
RUN echo '#!/bin/bash\nservice apache2 start\n/admin_bot.sh &\nexec apache2ctl -D FOREGROUND' > /entrypoint.sh && \
    chmod +x /entrypoint.sh

VOLUME /data
EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]