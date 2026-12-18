#!/bin/sh
# Prépare une fois les données de la démo, puis les range dans /app/demo-data (voir start.sh).
set -e
export APP_KEY="base64:$(head -c 32 /dev/urandom | base64)" # pour cette construction seulement : la vraie clé est dans Vercel

mkdir -p /tmp/storage/app/public /tmp/storage/logs \
    /tmp/storage/framework/cache/data /tmp/storage/framework/sessions /tmp/storage/framework/views
touch "$DB_DATABASE"

composer dump-autoload --optimize --no-interaction
php artisan migrate --force --seed
php artisan view:cache
mv /tmp/storage demo-data
