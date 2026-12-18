
FROM php:8.3-apache

RUN docker-php-ext-install pdo pdo_mysql
RUN mkdir -p /var/www/folio-private && chown www-data:www-data /var/www/folio-private && chmod 700 /var/www/folio-private

RUN a2enmod rewrite

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
