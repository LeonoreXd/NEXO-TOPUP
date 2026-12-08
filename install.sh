#!/bin/bash
# Install langsung di server/proot (butuh php 8.2+, composer, mysql)
set -e
composer create-project laravel/laravel app --no-interaction
cp -r overlay/. app/
cd app
cp .env.example .env
sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=mysql/; s/^# DB_HOST/DB_HOST/; s/^# DB_PORT/DB_PORT/; s/^# DB_DATABASE=.*/DB_DATABASE=topup/; s/^# DB_USERNAME=.*/DB_USERNAME=root/; s/^# DB_PASSWORD=.*/DB_PASSWORD=/' .env
php artisan key:generate
mysql -uroot -e "CREATE DATABASE IF NOT EXISTS topup" || echo "Buat database 'topup' manual & isi .env"
php artisan migrate --seed --force
echo "Selesai. Jalankan: php artisan serve --host=0.0.0.0"
echo "Admin: admin@topup.test / admin123 (GANTI!)"
