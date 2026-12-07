
FROM php:8.3-apache

# Mengaktifkan ekstensi MySQLi
RUN docker-php-ext-install mysqli

# Menyalin project ke web server
COPY . /var/www/html/

# Mengatur port Apache untuk Render
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

# Port aplikasi
EXPOSE 10000

# Menjalankan Apache
CMD ["apache2-foreground"]
