#!/bin/sh
set -e

if [ ! -f artisan ]; then
  echo '==> No Laravel project found, creating one...'
  composer create-project laravel/laravel . --no-interaction --prefer-dist
fi

if [ ! -f vendor/autoload.php ]; then
  echo '==> Installing Composer dependencies...'
  composer install --no-interaction --prefer-dist
fi

# if [ ! -d vendor/laravel/sanctum ]; then
#   echo '==> Installing Sanctum...'
#   composer require laravel/sanctum --no-interaction
#   php artisan install:api --no-interaction
# fi

# if [ ! -d vendor/spatie/laravel-permission ]; then
#   echo '==> Installing Spatie laravel-permission...'
#   composer require spatie/laravel-permission --no-interaction
#   php artisan vendor:publish --tag=permission-config --no-interaction
#   php artisan vendor:publish --tag=permission-migrations --no-interaction
# fi

if [ ! -f .env ]; then
  echo '==> Creating .env file from .env.example...'
  cp .env.example .env
fi

echo '==> Configuring database...'
sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=pgsql/' .env || true
sed -i 's|^DB_HOST=.*|DB_HOST=laravel-last-db|' .env || true
sed -i 's|^DB_PORT=.*|DB_PORT=5432|' .env || true
sed -i 's|^DB_DATABASE=.*|DB_DATABASE=laravel-last|' .env || true
sed -i 's|^DB_USERNAME=.*|DB_USERNAME=postgres|' .env || true
sed -i 's|^DB_PASSWORD=.*|DB_PASSWORD=password|' .env || true

echo '==> Running Artisan setup commands...'

if ! grep -q "^APP_KEY=base64:" .env; then
  echo '==> Generating APP_KEY...'
  php artisan key:generate --force --no-interaction
fi

if [ ! -L public/storage ]; then
  echo '==> Linking storage directory...'
  php artisan storage:link --no-interaction || true
fi

echo '==> Running migrations...'
php artisan migrate --force --no-interaction || true

echo '==> Dev server running on http://localhost:8000'
exec php artisan serve --host=0.0.0.0 --port=8000