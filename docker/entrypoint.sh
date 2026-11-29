#!/bin/sh
set -e

mkdir -p /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache

chmod -R 777 /var/www/html/storage /var/www/html/bootstrap/cache

if [ ! -f /var/www/html/vendor/autoload.php ]; then
    echo "Instalando dependências Composer no volume Linux..."
    composer install --no-interaction --prefer-dist
fi

exec php-fpm
