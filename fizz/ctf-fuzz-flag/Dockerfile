# Dockerfile
FROM php:8.2-apache

# Disable directory listing (we'll also include .htaccess)
RUN a2enmod rewrite

# Copy site
COPY . /var/www/html/

# Ensure proper permissions
RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

EXPOSE 80
