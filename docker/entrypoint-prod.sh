#!/bin/sh
set -e

echo "🚀 Iniciando aplicación en PRODUCCIÓN..."

# Espera a que MySQL esté listo
echo "⏳ Esperando a MySQL..."
while ! nc -z ${DB_HOST:-mysql} ${DB_PORT:-3306}; do
  sleep 1
done

echo "✅ MySQL disponible"

# Genera APP_KEY si no existe
if [ -z "$APP_KEY" ]; then
  echo "🔐 Generando APP_KEY..."
  php artisan key:generate --force
fi

# Limpia caché
echo "🧹 Limpiando caché..."
php artisan config:clear
php artisan route:clear
php artisan cache:clear

# Ejecuta migraciones
echo "📊 Ejecutando migraciones..."
php artisan migrate --force

# Optimiza autoloader
echo "⚡ Optimizando autoloader..."
composer dump-autoload --optimize --no-dev

# Caché config y rutas
echo "💾 Cachéando configuración y rutas..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Permisos
echo "🔒 Ajustando permisos..."
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data /app

echo "✨ Aplicación lista para producción"

# Ejecuta comando pasado o php-fpm
exec "$@"
