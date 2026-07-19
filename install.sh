#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
APP_DIR="$ROOT_DIR/app"

echo "==> Tahfidz easy install"
echo "Root: $ROOT_DIR"

if ! command -v composer >/dev/null 2>&1; then
  echo "ERROR: composer tidak ditemukan di PATH"
  exit 1
fi

if ! command -v php >/dev/null 2>&1; then
  echo "ERROR: php tidak ditemukan di PATH"
  exit 1
fi

cd "$APP_DIR"

echo "==> Composer config (dist + https only)"
composer config -g github-protocols https >/dev/null 2>&1 || true
composer config -g preferred-install dist >/dev/null 2>&1 || true
composer config -g secure-http true >/dev/null 2>&1 || true

echo "==> composer install"
composer install \
  --no-dev \
  --optimize-autoloader \
  --prefer-dist \
  --no-interaction \
  --no-ansi

if [ ! -f .env ]; then
  echo "==> copy .env.example -> .env"
  cp .env.example .env
  echo "PENTING: edit app/.env (DB_* dan APP_URL) lalu jalankan:"
  echo "  cd app && php artisan key:generate && php artisan config:cache"
else
  echo "==> .env sudah ada, skip copy"
fi

# Generate key only if empty
if grep -q '^APP_KEY=$' .env 2>/dev/null || grep -q '^APP_KEY=$' .env 2>/dev/null; then
  echo "==> generate APP_KEY"
  php artisan key:generate --force --no-interaction || true
fi

echo "==> permission storage & cache"
mkdir -p storage/framework/{cache/data,sessions,views} storage/logs storage/app/public bootstrap/cache
chmod -R 775 storage bootstrap/cache || true

echo "==> storage:link (abaikan jika gagal di shared hosting)"
php artisan storage:link --no-interaction >/dev/null 2>&1 || true

echo "==> clear/cache config"
php artisan config:clear >/dev/null 2>&1 || true
php artisan cache:clear >/dev/null 2>&1 || true
php artisan view:clear >/dev/null 2>&1 || true

echo ""
echo "DONE."
echo "1) Edit:  nano $APP_DIR/.env"
echo "2) Cache: cd $APP_DIR && php artisan config:cache"
echo "3) DB:    cd $APP_DIR && php artisan migrate --force   # jika DB baru"
echo "4) Buka:  nilai APP_URL di .env"
