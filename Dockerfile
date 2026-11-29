FROM php:8.4-apache

WORKDIR /var/www/html

COPY app/ ./app/
COPY data/ ./data/
COPY public/ ./public/

RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' \
    /etc/apache2/sites-available/000-default.conf

EXPOSE 80
