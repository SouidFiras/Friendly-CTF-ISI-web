# Dockerfile - PHP + Apache
FROM php:8.1-apache

# Copy site
COPY index.php /var/www/html/index.php

# Prepare sandbox dir and flag
RUN mkdir -p /home/ctf/sandbox \
 && chown -R www-data:www-data /home/ctf \
 && chmod 750 /home/ctf/sandbox

# Add a flag (replace with your real flag)
RUN echo "Securinets{T1_S4y3b_3L_C0MM4N3}" > /home/ctf/sandbox/flag.txt \
 && chown www-data:www-data /home/ctf/sandbox/flag.txt \
 && chmod 440 /home/ctf/sandbox/flag.txt

# Expose Apache port
EXPOSE 80

# Use the default apache entrypoint provided by the base image
