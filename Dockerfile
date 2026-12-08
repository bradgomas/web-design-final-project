FROM php:8.2-apache

RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install mysqli pgsql \
    && rm -rf /var/lib/apt/lists/*

COPY . /var/www/html/

WORKDIR /var/www/html

RUN echo "DirectoryIndex home.html index.php index.html" >> /etc/apache2/apache2.conf \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80

CMD ["apache2-foreground"]
