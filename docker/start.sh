#!/usr/bin/env bash
set -e

cd /var/www/html

mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         storage/app/public \
         bootstrap/cache \
         database

# Ensure a valid Laravel APP_KEY exists if not configured in Render env vars
if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    echo "Generated ephemeral APP_KEY. Set APP_KEY in Render Environment for persistent sessions."
fi

# Ensure SQLite file exists when using SQLite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_PATH")"
    touch "$DB_PATH"
    chmod 664 "$DB_PATH"
fi

# Link public storage
php artisan storage:link --force || true

# Clear and warm Laravel caches
php artisan config:clear
php artisan cache:clear || true
php artisan route:cache
php artisan view:cache
php artisan config:cache

# Run database migrations
echo "Running database migrations..."
php artisan migrate --force

PORT="${PORT:-10000}"
echo "Starting SiteCraft AI on 0.0.0.0:${PORT}..."
exec php artisan serve --host=0.0.0.0 --port="${PORT}"