#!/bin/sh
set -eu

# Ensure mounted storage volume has required Laravel directories and ownership.
mkdir -p \
    /var/www/html/storage/app/private \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

if [ "${1:-}" = "php-fpm" ]; then
    if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
        su-exec www-data php /var/www/html/artisan migrate --force
    fi

    su-exec www-data php /var/www/html/artisan optimize
    exec "$@"
fi

exec su-exec www-data "$@"
