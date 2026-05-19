FROM php:8.2-apache

# Habilitar la extensión mysqli para la base de datos
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copiar todo el contenido de nuestro proyecto a la carpeta pública de Apache
COPY . /var/www/html/

# Exponer el puerto 80 para la web
EXPOSE 80
