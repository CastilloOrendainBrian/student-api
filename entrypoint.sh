#!/bin/sh
set -e

if [ ! -f .env ]; then
  echo '==> No .env file found, creating from .env.example...'
  cp .env.example .env
fi

if [ ! -f vendor/autoload.php ]; then
  echo '==> Installing Composer dependencies...'
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ ! -L public/storage ]; then
  echo '==> Linking storage directory...'
  php artisan storage:link --no-interaction || true
fi

# Ensure permissions on storage and bootstrap cache
chmod -R 775 storage bootstrap/cache || true

exec "$@"