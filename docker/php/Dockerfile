FROM php:8.3-fpm-alpine

# Install mysqli extension
RUN docker-php-ext-install mysqli

# Application working directory
WORKDIR /var/www/html

COPY ./src .

EXPOSE 9000
