#!/bin/sh
set -e

echo "[Remobi] Starting entrypoint..."

# 1. Copy .env.production jika .env belum ada
if [ ! -f /var/www/html/.env ]; then
    cp /var/www/html/.env.production /var/www/html/.env
    echo "[Remobi] .env copied from production template"
fi

# 2. Tunggu DB ready
echo "[Remobi] Waiting for database..."
for i in $(seq 1 30); do
    php /var/www/html/artisan db:monitor > /dev/null 2>&1 && break
    mysql -h "${DB_HOST:-remobi-db}" -u "${DB_USERNAME:-remobi}" -p"${DB_PASSWORD}" -e "SELECT 1" > /dev/null 2>&1 && break
    echo "  ...waiting ($i/30)"
    sleep 2
done

# 3. Migrate + seed
echo "[Remobi] Running migrations..."
php /var/www/html/artisan migrate --force

echo "[Remobi] Running seeders..."
php /var/www/html/artisan db:seed --force 2>/dev/null || echo "  (seeder skipped or already seeded)"

# 4. Storage link
php /var/www/html/artisan storage:link 2>/dev/null || true

# 5. Cache optimization
echo "[Remobi] Optimizing cache..."
php /var/www/html/artisan config:cache
php /var/www/html/artisan route:cache
php /var/www/html/artisan view:cache
php /var/www/html/artisan event:cache 2>/dev/null || true

# 6. Permissions
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

echo "[Remobi] Entrypoint complete. Starting supervisor..."

# 7. Start supervisor (nginx + php-fpm + queue worker)
exec supervisord -n -c /etc/supervisord.conf
