#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

cd "$ROOT/backend"
[ -f .env ] || cp .env.example .env
composer install --no-dev --optimize-autoloader
php artisan key:generate --force
php artisan system:install
npm install
npm run build

cd "$ROOT/frontend"
npm install
npm run build

echo "Instalacao concluida."
