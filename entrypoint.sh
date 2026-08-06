#!/bin/sh

# Ensure Laravel storage and cache directories exist
mkdir -p storage/app/public \
         storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

# Grant write permissions to storage and bootstrap/cache
chmod -R 777 storage bootstrap/cache 2>/dev/null || true

exec "$@"