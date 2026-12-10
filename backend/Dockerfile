FROM php:8.3-apache

# Extensión para conectarse a MySQL con PDO y mod_rewrite para el .htaccess
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

# Composer, para generar el autoload
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Apache sirve solo la carpeta public/
COPY docker/apache/vhost.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY . .

# El código se monta como volumen en docker-compose, así que vendor/ se genera al arrancar
CMD ["sh", "-c", "composer install --no-interaction --no-progress && apache2-foreground"]
