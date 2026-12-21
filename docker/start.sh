#!/usr/bin/env bash
set -e

cd /var/www/html

mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         storage/app/public \
         bootstrap/cache

# Ensure public storage symlink exists
php artisan storage:link --force || true

# Clear stale caches, then cache for production
php artisan config:clear
php artisan cache:clear || true
php artisan route:cache
php artisan view:cache
php artisan config:cache

# Run database migrations safely
if [ -n "${DB_HOST:-}" ] || [ -n "${DB_URL:-}" ] || [ "${DB_CONNECTION:-}" = "sqlite" ]; then
    if [ "${DB_CONNECTION:-}" = "sqlite" ]; then
        mkdir -p database
        touch "${DB_DATABASE:-database/database.sqlite}"
    fi
    echo "Running database migrations..."
    php artisan migrate --force
fi

echo "Starting Laravel server on port ${PORT:-8080}..."
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"