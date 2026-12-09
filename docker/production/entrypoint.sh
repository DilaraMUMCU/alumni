#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-8080}"
export PORT

# Render Nginx config with dynamic $PORT (required by Render, Railway, Fly.io, Cloud Run)
envsubst '${PORT}' < /etc/nginx/http.d/default.conf.template > /etc/nginx/http.d/default.conf

# Ensure runtime writable directories
mkdir -p /var/www/storage/framework/cache \
         /var/www/storage/framework/sessions \
         /var/www/storage/framework/views \
         /var/www/storage/logs \
         /var/www/logs \
         /var/www/bootstrap/cache
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache /var/www/logs

# Cache Laravel config, routes, and views for maximum production speed
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run pending database migrations safely if DB is reachable
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force || echo "[entrypoint] Warning: migrate skipped or DB not ready yet."
fi

# Ensure ADMIN_EMAIL user has admin role if configured
php artisan app:ensure-admin || echo "[entrypoint] Warning: ensure-admin skipped."

# Start PHP-FPM in background and Nginx in foreground
php-fpm -D
exec nginx -g "daemon off;"
