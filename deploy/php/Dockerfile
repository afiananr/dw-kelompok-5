# Build context: root repo (lihat deploy/docker-compose.yml)
FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql

# Teruskan environment variable container ke PHP (getenv)
RUN echo 'PassEnv DB_HOST DB_PORT DB_NAME DB_USER DB_PASS' > /etc/apache2/conf-enabled/passenv.conf \
 && echo 'ServerTokens Prod' >> /etc/apache2/conf-enabled/security.conf \
 && echo 'ServerSignature Off' >> /etc/apache2/conf-enabled/security.conf \
 && echo 'expose_php = Off' > /usr/local/etc/php/conf.d/hardening.ini \
 && echo 'display_errors = Off' >> /usr/local/etc/php/conf.d/hardening.ini \
 && printf '<IfModule mpm_prefork_module>\n  StartServers 2\n  MinSpareServers 2\n  MaxSpareServers 4\n  MaxRequestWorkers 12\n</IfModule>\n' > /etc/apache2/conf-enabled/lowmem.conf

# Kode dashboard diambil langsung dari folder 05-dashboard di repo
COPY 05-dashboard/ /var/www/html/

# config.php versi server (membaca kredensial dari environment, tanpa password tertulis).
# File asli 05-dashboard/api/config.php memang di-.gitignore, jadi tidak ikut di repo.
COPY deploy/php/config.php /var/www/html/api/config.php

# Buang file yang tidak perlu dibuka publik
RUN rm -rf /var/www/html/api/test_connection.php \
           /var/www/html/tomcat-mondrian \
           /var/www/html/*.md \
           /var/www/html/*.png \
 && chown -R www-data:www-data /var/www/html
