#!/bin/sh
# Prepara el proyecto dentro del contenedor. Se puede ejecutar varias veces:
# solo hace lo que falte.
set -e

composer install --no-interaction
CI=true pnpm install --frozen-lockfile

if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q '^APP_KEY=[^[:space:]]' .env; then
    php artisan key:generate --no-interaction
fi

# Las vistas compiladas guardan rutas absolutas. Si se generaron fuera de
# Docker apuntan a la carpeta del host, que aquí no existe (/app).
php artisan view:clear
php artisan optimize:clear > /dev/null

touch database/database.sqlite
php artisan migrate --force

if [ "$(php artisan tinker --execute='echo App\Models\User::count();')" = "0" ]; then
    php artisan db:seed --class=DemoSeeder --force
fi
