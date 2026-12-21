#!/bin/sh
set -e

cd /var/www/html

DB_HOST="${DB_HOST:-mysql}"
DB_PORT="${DB_PORT:-3306}"
DB_DATABASE="${DB_DATABASE:-simfutsal}"
DB_USERNAME="${DB_USERNAME:-simfutsal}"
DB_PASSWORD="${DB_PASSWORD:-simfutsal}"

echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT}..."
i=0
until php -r "new PDO('mysql:host=${DB_HOST};port=${DB_PORT};dbname=${DB_DATABASE}', '${DB_USERNAME}', '${DB_PASSWORD}');" >/dev/null 2>&1; do
    i=$((i + 1))
    if [ "$i" -ge 60 ]; then
        echo "MySQL is not reachable after 60 attempts, aborting." >&2
        exit 1
    fi
    sleep 2
done
echo "MySQL is ready."

# Install PHP dependencies if vendor/ is missing (e.g. fresh clone)
if [ ! -f vendor/autoload.php ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --prefer-dist
fi

# Public storage symlink for uploaded images (logo, homepage, fields, QRIS)
if [ ! -L public/storage ]; then
    php artisan storage:link --quiet || true
fi

# --no-reload passes the container environment (DB_HOST, etc.) to the PHP
# server process and allows PHP_CLI_SERVER_WORKERS to spawn multiple workers.
exec php artisan serve --host=0.0.0.0 --port=8000 --no-reload
