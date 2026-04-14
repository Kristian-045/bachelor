#!/bin/sh
set -e

echo "==> Setting permissions and ensuring directories..."
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/framework/views
mkdir -p /var/www/html/storage/framework/cache/data
mkdir -p /var/www/html/storage/app/public
mkdir -p /var/www/html/storage/logs

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Only cache in production
if [ "$APP_ENV" = "production" ]; then
    echo "==> Caching config, routes and views..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
else
    echo "==> Clearing cached config (Dev/Test mode)..."
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
fi


echo "==> Running migrations..."
php artisan migrate --force

echo "==> Checking if seeding is needed..."

USER_COUNT=$(php artisan tinker --execute="echo User::count();" 2>/dev/null | tail -1)

if [ "$APP_ENV" = "production" ]; then
    if [ "$USER_COUNT" = "0" ]; then
        echo "==> Fresh production database detected, running migrations and seeders..."
        php artisan migrate --force
        php artisan db:seed --force
    else
        echo "==> Production database already seeded, skipping..."
    fi
else
    echo "==> Non-production environment, forcing fresh migrate and seed..."
    php artisan migrate:fresh --seed --force
fi


echo "==> Starting services..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
