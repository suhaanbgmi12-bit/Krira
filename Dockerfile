# Krira - Production Dockerfile for Render / Cloud Hosting
FROM php:8.2-apache

# Install dependencies and required PHP extensions
RUN apt-get update && apt-get install -y \
    curl \
    libcurl4-openssl-dev \
    && docker-php-ext-install curl \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Configure production PHP settings (never output warnings into HTML)
RUN { \
    echo 'display_errors = Off'; \
    echo 'log_errors = On'; \
    echo 'error_reporting = E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED'; \
    echo 'session.save_path = "/tmp"'; \
} > /usr/local/etc/php/conf.d/krira-prod.ini

# Set working directory
WORKDIR /var/www/html

# Copy all application files
COPY . /var/www/html/

# Bind Apache to Render's dynamic PORT environment variable & enable .htaccess rules
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf \
    && { \
        echo 'ServerName localhost'; \
        echo '<Directory /var/www/html>'; \
        echo '    AllowOverride All'; \
        echo '    Options -Indexes +FollowSymLinks'; \
        echo '    Require all granted'; \
        echo '</Directory>'; \
    } > /etc/apache2/conf-enabled/krira-security.conf
ENV PORT=80

# Configure write permissions for local data fallback storage
RUN mkdir -p /var/www/html/data \
    && chown -R www-data:www-data /var/www/html/data \
    && chmod -R 775 /var/www/html/data

EXPOSE 80

CMD ["apache2-foreground"]
