#!/bin/sh
set -e

mkdir -p /var/www/html/storage/app/public/reports \
         /var/www/html/storage/framework/cache \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Pastikan symlink public/storage -> storage/app/public tersedia
if [ ! -L /var/www/html/public/storage ]; then
    php artisan storage:link --force || true
fi

# Jalankan migrasi otomatis hanya pada container utama (php-fpm), bukan worker
if [ "$1" = "php-fpm" ]; then
    echo "Menjalankan migrasi database..."
    php artisan migrate --force
fi

exec "$@"
