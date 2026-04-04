#!/bin/sh
set -e

echo "🚀 Iniciando aplicación..."

# Espera a MySQL (máximo 30 segundos)
COUNTER=0
while [ $COUNTER -lt 30 ]; do
  if nc -z ${DB_HOST:-mysql} ${DB_PORT:-3306} 2>/dev/null; then
    echo "✅ MySQL está disponible"
    break
  fi
  COUNTER=$((COUNTER + 1))
  sleep 1
done

# Permisos
chmod -R 775 storage bootstrap/cache public 2>/dev/null || true

echo "✨ Aplicación lista. Iniciando PHP-FPM..."

# Ejecuta PHP-FPM
exec php-fpm
