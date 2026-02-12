FROM php:8.2-apache

# Instalacja rozszerzeń PHP dla MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Włączenie modułu mod_rewrite dla Apache (opcjonalnie, ale przydatne)
RUN a2enmod rewrite

# Kopiowanie konfiguracji Apache
COPY docker/apache/vhost.conf /etc/apache2/sites-available/000-default.conf

# Ustawienie katalogu roboczego
WORKDIR /var/www/html
