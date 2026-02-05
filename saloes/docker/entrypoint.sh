#!/usr/bin/env sh
set -e

mkdir -p storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

if [ ! -f vendor/autoload.php ]; then
  export COMPOSER_PROCESS_TIMEOUT=2000
  export COMPOSER_HTTP_TIMEOUT=2000
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

exec "$@"
