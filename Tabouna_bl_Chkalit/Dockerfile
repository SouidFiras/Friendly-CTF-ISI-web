# Use official PHP with Apache
FROM php:8.2-apache

# Copy app into Apache document root
WORKDIR /var/www/html
COPY index.php /var/www/html/index.php

# Ensure permissions are fine
RUN chown -R www-data:www-data /var/www/html

# Expose port 80
EXPOSE 80

# Start Apache in foreground (default for php:apache), no extra CMD needed
