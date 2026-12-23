
#!/bin/bash
set -e

cd /var/www/html

echo "Preparing Laravel directories..."

mkdir -p storage/framework/cache \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

echo "Clearing old Laravel configuration..."
php artisan config:clear

echo "Caching Laravel configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Running database migrations..."
php artisan migrate --force

echo "Applying final permissions..."
chown -R www-data:www-data storage bootstrap/cache

echo "Starting Apache..."
exec apache2-foreground
