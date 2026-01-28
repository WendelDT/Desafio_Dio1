FROM php:8.3.30-apache-bookworm

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
