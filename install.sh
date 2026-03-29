#!/bin/bash

# Script de instalación para Sistema de Contabilidad - Iglesia El Jaguey
# Este script configura el proyecto Laravel completamente

set -e

echo "================================"
echo "Instalando Sistema de Contabilidad"
echo "Iglesia El Jaguey"
echo "================================"
echo ""

# Paso 1: Instalar dependencias de Composer
echo "[1/6] Instalando dependencias de Composer..."
if ! command -v composer &> /dev/null; then
    echo "ERROR: Composer no está instalado. Instálalo desde https://getcomposer.org/"
    exit 1
fi
composer install --no-interaction

# Paso 2: Instalar dependencias de Node
echo "[2/6] Instalando dependencias de Node..."
if ! command -v npm &> /dev/null; then
    echo "ERROR: Node.js/npm no está instalado. Instálalo desde https://nodejs.org/"
    exit 1
fi
npm install

# Paso 3: Generar clave de aplicación
echo "[3/6] Generando clave de aplicación..."
php artisan key:generate

# Paso 4: Ejecutar migraciones
echo "[4/6] Ejecutando migraciones..."
php artisan migrate --force

# Paso 5: Ejecutar seeders
echo "[5/6] Insertando datos de ejemplo..."
php artisan db:seed

# Paso 6: Compilar assets (TailwindCSS)
echo "[6/6] Compilando assets..."
npm run build

echo ""
echo "================================"
echo "✓ ¡Instalación completada!"
echo "================================"
echo ""
echo "Pasos siguientes:"
echo ""
echo "1. Inicia el servidor con:"
echo "   php artisan serve"
echo ""
echo "2. Abre en tu navegador:"
echo "   http://localhost:8000"
echo ""
echo "3. Credenciales de prueba:"
echo "   Email: admin@iglesia.local"
echo "   Contraseña: password"
echo ""
echo "   Email: tesorero@iglesia.local"
echo "   Contraseña: password"
echo ""
