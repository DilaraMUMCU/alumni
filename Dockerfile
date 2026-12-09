# ==============================================================================
# Production Multi-Purpose Dockerfile (Render, Railway, Fly.io, Coolify, VPS)
# PHP 8.2-FPM + Nginx + OPcache + Optimized Composer Autoloader
# ==============================================================================
FROM php:8.2-fpm-alpine

# Install system dependencies, Nginx, and PHP extensions
RUN apk add --no-cache \
    ca-certificates \
    nginx \
    bash \
    curl \
    libpng-dev \
    libzip-dev \
    oniguruma-dev \
    libxml2-dev \
    icu-dev \
    gettext \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        opcache \
    && rm -rf /var/cache/apk/*

# Copy Composer binary
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy Composer manifests first for layer caching
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

# Copy application source
COPY . .

# Run post-autoload package discovery
RUN composer dump-autoload --optimize --no-dev

# Apply production PHP & Nginx configs
COPY docker/production/php.ini /usr/local/etc/php/conf.d/99-production.ini
COPY docker/production/nginx.conf /etc/nginx/http.d/default.conf.template
COPY docker/production/entrypoint.sh /usr/local/bin/entrypoint.sh

# Normalize line endings & permissions
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs logs bootstrap/cache /run/nginx \
    && chown -R www-data:www-data storage bootstrap/cache logs

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV PORT=8080

EXPOSE 8080

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD curl -fsS http://127.0.0.1:${PORT}/api/health || exit 1

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
