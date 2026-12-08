#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"
[ -f database/database.sqlite ] || touch database/database.sqlite
[ -f .env ] || cp .env.example .env
composer install --no-interaction --prefer-dist
grep -q "APP_KEY=base64" .env || php artisan key:generate --force
php artisan migrate:fresh --seed --force
echo "Login: admin@cargotrace.test / password"
php artisan serve
