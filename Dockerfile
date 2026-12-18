FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
 && a2enmod headers

COPY --chown=www-data:www-data . /var/www/html/

HEALTHCHECK --interval=10s --timeout=3s --retries=5 \
  CMD curl -fs http://localhost/ -o /dev/null || exit 1
