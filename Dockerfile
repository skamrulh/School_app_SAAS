FROM php:8.2-apache

# Install system dependencies including oniguruma for mbstring
RUN apt-get update && apt-get install -y \
    libonig-dev \
    libcurl4-openssl-dev \
    && docker-php-ext-install pdo_mysql mbstring curl

# Enable Apache mod_rewrite for pretty URLs
RUN a2enmod rewrite

# Set the default document root and configure Apache DocumentRoot to /var/www/html
ENV APACHE_DOCUMENT_ROOT /var/www/html
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf

# Copy the project files into the container
WORKDIR /var/www/html
COPY . .

# Ensure .htaccess works: allowOverride all in Apache (already set by default in 000-default, but explicit)
RUN mkdir -p /var/lock/apache2 /var/log/apache2 /var/run/apache2

EXPOSE 80