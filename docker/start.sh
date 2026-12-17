#!/bin/sh
# Dijalankan setiap kali container menyala di Render.
# Disk Render gratis tidak permanen, jadi database SQLite dibuat dan di-seed ulang tiap start.
set -e

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY belum diisi di environment Render." >&2
    exit 1
fi

# Jangan sampai server publik memakai password seed lokal.
if [ -z "$DEMO_PASSWORD" ] || [ "$DEMO_PASSWORD" = "Latihan-123!" ]; then
    echo "DEMO_PASSWORD wajib diisi dan berbeda dari password latihan lokal." >&2
    exit 1
fi

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
touch database/database.sqlite
chown www-data:www-data database/database.sqlite

php artisan migrate --force
php artisan db:seed --force
php artisan db:seed --class=TugasP02Seeder --force

php artisan config:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache database

# Render memberi nomor port lewat variabel PORT; hosting lain (Back4app) memakai port 80 dari EXPOSE.
PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
