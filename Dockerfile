# Démo en ligne de Moving Frame (Marathon du web 2026) (Vercel, conteneur).
# La base est créée et remplie pendant la construction ; chaque instance démarre avec une copie neuve.

FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
# La version de PHP de cette étape est sans importance : l'image finale la vérifie au chargement.
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress --ignore-platform-reqs

# Paquets de développement : Faker sert à remplir la base, il n'est pas copié dans l'image finale.
FROM vendor AS vendor-dev
RUN composer install --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress --ignore-platform-reqs

FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --ignore-scripts
# .gitignore : sans lui, Tailwind lirait aussi vendor/ et ajouterait des classes inutiles.
COPY vite.config.js .gitignore ./
COPY resources ./resources
# Tailwind lit aussi les classes écrites en PHP (couleurs des alertes dans app/View/Components).
COPY app ./app
COPY public ./public
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

FROM dunglas/frankenphp:1-php8.4-alpine AS base
WORKDIR /app
ENV APP_NAME="Moving Frame" \
    APP_ENV=production \
    APP_DEBUG=false \
    APP_LOCALE=fr \
    APP_FALLBACK_LOCALE=en \
    APP_FAKER_LOCALE=fr_FR \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=warning \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/tmp/storage/database.sqlite \
    LARAVEL_STORAGE_PATH=/tmp/storage \
    FILESYSTEM_DISK=public \
    SESSION_DRIVER=cookie \
    CACHE_STORE=file \
    QUEUE_CONNECTION=sync \
    MAIL_MAILER=array \
    COMPOSER_ALLOW_SUPERUSER=1
COPY --from=vendor /usr/bin/composer /usr/bin/composer
COPY . .

FROM base AS data
COPY --from=vendor-dev /app/vendor ./vendor
RUN sh deploy/build-demo.sh

FROM base
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build
COPY --from=data --chown=www-data:www-data /app/demo-data ./demo-data
RUN mkdir -p /tmp/storage/framework/views /tmp/storage/framework/cache/data /tmp/storage/logs /data/caddy /config/caddy \
    && composer dump-autoload --no-dev --optimize --no-interaction \
    && rm -rf /tmp/storage \
    && ln -sfn /tmp/storage/app/public public/storage \
    && chown -R www-data:www-data /data /config

USER www-data
CMD ["sh", "deploy/start.sh"]
