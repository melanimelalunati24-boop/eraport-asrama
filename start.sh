#!/usr/bin/env bash
set -e

# Sesuaikan port jika platform menyediakan $PORT (default 80)
if [ -n "$PORT" ]; then
    sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf
fi

# Pastikan database.sqlite tersedia
mkdir -p /var/www/html/database
touch /var/www/html/database/database.sqlite
chown -R www-data:www-data /var/www/html/database /var/www/html/storage /var/www/html/bootstrap/cache

# Jalankan migrasi & seeder jika tabel belum ada (aman, tidak menimpa data yang sudah ada)
php /var/www/html/artisan migrate --force || true

# Bersihkan & perbarui cache aplikasi
php /var/www/html/artisan config:clear || true
php /var/www/html/artisan route:clear || true
php /var/www/html/artisan view:clear || true

exec apache2-foreground