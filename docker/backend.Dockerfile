FROM php:8.2-apache

# Modifier le DocumentRoot
ENV APACHE_DOCUMENT_ROOT /var/www/html/E-PERMIS/public

RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY . /var/www/html

RUN docker-php-ext-install mysqli \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html
