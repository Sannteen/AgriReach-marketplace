# Use PHP 8.4 with PHP-FPM.
FROM php:8.4-fpm-alpine

# Install Composer.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install the extensions needed for MySQL and form validation.
RUN apk add --no-cache oniguruma-dev \
    && docker-php-ext-install pdo_mysql mbstring

# Copy custom PHP configuration.
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

# Set the application working directory.
WORKDIR /var/www/html



