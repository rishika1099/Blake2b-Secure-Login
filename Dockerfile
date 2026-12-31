# PHP, Apache and MariaDB in one container. All data is reset on every start.
FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends mariadb-server \
    && docker-php-ext-install mysqli \
    && a2enmod rewrite headers \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/php.ini $PHP_INI_DIR/conf.d/demo.ini
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY --chmod=755 docker/start.sh /usr/local/bin/start-demo
COPY sql/setup.sql /opt/setup.sql
COPY *.php /var/www/html/
COPY LICENSE-Blake2b.txt favicon.svg /var/www/html/
COPY css /var/www/html/css

ENV PORT=10000
CMD ["start-demo"]
