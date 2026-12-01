FROM php:8.4-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && printf '%s\n' '<Directory /var/www/html/yams>' '    AllowOverride FileInfo' '</Directory>' > /etc/apache2/conf-available/yams.conf \
    && a2enconf yams \
    && install -d -m 0700 -o www-data -g www-data /var/lib/yams/sessions \
    && printf '%s\n' 'session.save_path = "/var/lib/yams/sessions"' > "$PHP_INI_DIR/conf.d/yams-session.ini"

COPY yams/ /var/www/html/yams/
COPY docker/config.php /var/www/html/yams/config/config.php

