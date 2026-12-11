#!/usr/bin/env bash
set -e

PORT_TO_USE="${PORT:-80}"
sed -ri -e "s/Listen 80/Listen ${PORT_TO_USE}/g" /etc/apache2/ports.conf
sed -ri -e "s/:80/:${PORT_TO_USE}/g" /etc/apache2/sites-available/*.conf

php artisan config:clear || true
php artisan route:cache || true
php artisan view:cache || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${RUN_SEEDER:-false}" = "true" ]; then
    php artisan db:seed --force
fi

exec apache2-foreground
