FROM php:8.0-apache

# Instala SQLite y extensiones necesarias
RUN apt-get update \
    && apt-get install -y --no-install-recommends libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# Habilita mod_rewrite por si se necesita
RUN a2enmod rewrite

# Copia la aplicación
COPY . /var/www/html/

# Asegura carpeta de datos con permisos
RUN mkdir -p /var/www/html/data \
    && chown -R www-data:www-data /var/www/html/data

EXPOSE 80
CMD ["apache2-foreground"]
