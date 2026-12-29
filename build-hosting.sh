#!/bin/sh
# Menyusun dist/htdocs (jalankan dari root proyek).
set -e
rm -rf dist && mkdir -p dist/htdocs/core
cp -r public/. dist/htdocs/
rm -f dist/htdocs/uploads/*
cp -r app bootstrap config database lang resources routes storage vendor artisan composer.json composer.lock dist/htdocs/core/
rm -f dist/htdocs/core/storage/logs/*.log dist/htdocs/core/storage/framework/views/*.php dist/htdocs/core/storage/framework/sessions/* dist/htdocs/core/bootstrap/cache/*.php
rm -rf dist/htdocs/core/storage/framework/cache/data/*
printf 'Require all denied\n' > dist/htdocs/core/.htaccess
sed 's/APP_ENV=local/APP_ENV=production/; s/DB_HOST=127.0.0.1/DB_HOST=ISI_HOST_MYSQL/' .env.example > dist/htdocs/core/.env
sed -i "s#APP_KEY=#APP_KEY=base64:$(head -c 32 /dev/urandom | base64)#" dist/htdocs/core/.env
cp docs/cek-hosting.php dist/htdocs/
