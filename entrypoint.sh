#!/bin/sh
set -e

echo "==> Waiting for database connection..."
MAX_RETRIES=5
COUNT=0

until nc -z mysql 3306 || [ $COUNT -eq $MAX_RETRIES ]; do
  echo "MySQL is unavailable - sleeping (Attempt $((COUNT+1))/$MAX_RETRIES)"
  COUNT=$((COUNT+1))
  sleep 3
done

if [ $COUNT -eq $MAX_RETRIES ]; then
  echo "==> Error: Database connection timed out after $MAX_RETRIES attempts."
  exit 1
fi

echo "==> Database is up!"

echo "==> Setting permissions and ensuring directories..."
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/framework/views
mkdir -p /var/www/html/storage/framework/cache/data
mkdir -p /var/www/html/storage/app/public
mkdir -p /var/www/html/storage/logs

# Ensure the public/storage symlink exists
php artisan storage:link --force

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
