# Deploy Tahfidz (sangat mudah)

Repo: https://github.com/dwyn-ux/tahfidz2.git

## Cara cepat (recommended)

Di folder domain, misalnya `tahfidz2.ponpesashiddiq.or.id`:

```bash
# jika folder masih kosong / baru
git clone https://github.com/dwyn-ux/tahfidz2.git .

# jika sudah pernah clone
git pull origin main

# install 1 perintah
bash install.sh

# edit database + url
nano app/.env

# cache config
cd app
php artisan config:cache
```

Selesai. Buka domainnya.

## Isi `.env` minimal

```env
APP_URL=https://tahfidz2.ponpesashiddiq.or.id
APP_ENV=production
APP_DEBUG=false

DB_DATABASE=ponpesa7_tahfidz2
DB_USERNAME=ponpesa7_tahfidz2
DB_PASSWORD=password_db_kamu
```

## Kalau folder domain tidak kosong

```bash
mv .htaccess .htaccess.bak 2>/dev/null || true
git init
git remote add origin https://github.com/dwyn-ux/tahfidz2.git
git fetch origin
git checkout -b main origin/main
bash install.sh
nano app/.env
cd app && php artisan config:cache
```

## Catatan

- Document root domain = folder ini (ada `index.php` di root)
- Kode Laravel ada di folder `app/`
- `vendor/` di-install lewat Composer (tidak di-commit)
- `.env` tidak di-commit
- Web PHP disarankan 8.1 (sudah di `.htaccess`)
- Composer CLI boleh PHP 8.4 karena `composer.json` sudah set platform 8.1

## Update berikutnya

```bash
git pull origin main
bash install.sh
cd app && php artisan config:cache
```
