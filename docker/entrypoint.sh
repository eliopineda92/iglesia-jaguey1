#!/bin/sh
set -e

# Espera a que MySQL esté listo
echo "Esperando a que MySQL esté disponible..."
while ! nc -z ${DB_HOST:-mysql} ${DB_PORT:-3306}; do
  sleep 1
done

echo "MySQL está disponible. Iniciando aplicación..."

# Genera APP_KEY si no existe
if [ -z "$APP_KEY" ]; then
  echo "Generando APP_KEY..."
  php artisan key:generate --force
fi

# Ejecuta migraciones
echo "Ejecutando migraciones..."
php artisan migrate --force

# Limpia caché
php artisan config:cache
php artisan route:cache

# Instala dependencias Node si falta node_modules
if [ ! -d "node_modules" ]; then
  echo "Instalando dependencias Node..."
  npm install
fi

# Construye assets
echo "Construyendo assets..."
npm run build

# Inicia supervisord (que ejecuta PHP-FPM, Laravel Queue y npm dev)
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
