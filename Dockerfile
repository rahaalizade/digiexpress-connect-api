# Use PHP 8.2 FPM Alpine as base image
FROM artifactory.digikala.com/docker/php:8.2-fpm-alpine

# Set working directory
WORKDIR /var/www/html

# Install system dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    postgresql-dev \
    icu-dev \
    nodejs \
    npm \
    autoconf \
    gcc \
    g++ \
    make \
    && rm -rf /var/cache/apk/*

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo \
        pdo_pgsql \
        pgsql \
        mbstring \
        zip \
        gd \
        intl \
        opcache

# Install Redis extension (using PECL for better compatibility)
RUN pecl install redis \
    && docker-php-ext-enable redis

# Copy application files first
COPY . .

# Install Composer
COPY --from=artifactory.digikala.com/docker/composer:latest /usr/bin/composer /usr/bin/composer

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Set proxy environment variables
ENV http_proxy="http://172.30.23.24:8000" \
    https_proxy="http://172.30.23.24:8000" \
    no_proxy="git.digiexpress.ir,git.digikala.com,.digikala.com,artifactory.digikala.com"
    
# Install Node.js dependencies (including dev dependencies for build)
RUN npm ci

# Build frontend assets
RUN npm run build

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# Copy configuration files
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisor/supervisord.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/custom.ini

# Create necessary directories
RUN mkdir -p /var/log/supervisor \
    && mkdir -p /run/nginx

# Expose port 80
EXPOSE 80

# Start supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]


