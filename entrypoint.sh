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
mkdir -p /var/www/html/storage/app/private
mkdir -p /var/www/html/storage/logs
mkdir -p /var/www/html/public/docs

# Ensure the public/storage symlink exists
php artisan storage:link --force

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public/docs
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public/docs

if [ "$APP_ENV" = "production" ]; then
    echo "==> Production: Caching assets..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
else
    echo "==> Development: Clearing cache..."
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
fi

is_database_empty() {
    TABLE_COUNT=$(php artisan tinker --execute="echo count(\Illuminate\Support\Facades\Schema::getTables());" 2>/dev/null | grep -E '^[0-9]+$' || echo "0")
    if [ "$TABLE_COUNT" = "0" ]; then return 0; else return 1; fi
}

if is_database_empty; then
    echo "==> Empty database detected. Running migrations and seeding..."
    php artisan migrate --force
    php artisan db:seed --force
else
    echo "==> Existing tables detected. Attempting to migrate..."
    if ! php artisan migrate --force; then
        if [ "$APP_ENV" != "production" ]; then
            echo "==> Development: Migration failed, forcing refresh..."
            php artisan migrate:fresh --seed --force
        else
            echo "==> Production: Migration failed. Manual intervention required."
            exit 1
        fi
    fi
fi

echo "==> Starting services..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
