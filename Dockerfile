# Imagen base: PHP 8.1 con Apache incluido
FROM php:8.1-apache

# Instalar extensión mysqli (necesaria para conectar con MySQL)
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Habilitar mod_rewrite de Apache (buena práctica)
RUN a2enmod rewrite

# Copiar todos los archivos del proyecto al servidor
COPY . /var/www/html/

# Dar permisos correctos
RUN chown -R www-data:www-data /var/www/html

# Apache escucha en el puerto 80
EXPOSE 80