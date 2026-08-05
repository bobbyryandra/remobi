# Remobi - Laravel Production Docker
# Self-contained: PHP-FPM + nginx + supervisord (queue worker)
# Uses external MariaDB on host (cxindonesia VPS already has MariaDB)
FROM php:8.3-fpm-alpine

LABEL app="remobi" version="1.0"

# Install system deps
RUN apk add --no-cache \
    nginx \
    supervisor \
    mysql-client \
    git \
    curl \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    libxml2-dev

# PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql pdo_sqlite zip gd mbstring exif pcntl bcmath soap

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy app (respects .dockerignore)
COPY . .

# Entrypoint
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# Install deps + optimize
RUN composer install --no-dev --optimize-autoloader --no-interaction --quiet

# Build assets
RUN apk add --no-cache nodejs npm \
    && npm ci --silent \
    && npm run build \
    && apk del nodejs npm

# Permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache

# Configs
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisord.conf

EXPOSE 8095

CMD ["/entrypoint.sh"]
