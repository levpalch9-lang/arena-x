#!/usr/bin/env bash
set -euo pipefail

composer install --no-interaction --prefer-dist
if [ ! -f .env ]; then cp .env.example .env; fi
php artisan key:generate --force
mkdir -p database
touch database/database.sqlite
php artisan migrate --seed --force
npm install
npm run build
