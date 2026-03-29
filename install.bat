@echo off
REM Script de instalación para Windows
REM Sistema de Contabilidad - Iglesia El Jaguey

echo.
echo ================================
echo Instalando Sistema de Contabilidad
echo Iglesia El Jaguey
echo ================================
echo.

REM Paso 1: Instalar dependencias de Composer
echo [1/5] Instalando dependencias de Composer...
call composer install --no-interaction
if errorlevel 1 (
    echo ERROR: Verifica que Composer este instalado y en el PATH
    pause
    exit /b 1
)

REM Paso 2: Instalar dependencias de Node
echo [2/5] Instalando dependencias de Node...
call npm install
if errorlevel 1 (
    echo ERROR: Verifica que Node.js/npm este instalado
    pause
    exit /b 1
)

REM Paso 3: Generar clave de aplicación
echo [3/5] Generando clave de aplicacion...
call php artisan key:generate

REM Paso 4: Ejecutar migraciones
echo [4/5] Ejecutando migraciones...
call php artisan migrate --force

REM Paso 5: Ejecutar seeders
echo [5/5] Insertando datos de ejemplo...
call php artisan db:seed

echo.
echo ================================
echo OK - Instalacion completada!
echo ================================
echo.
echo Pasos siguientes:
echo.
echo 1. Inicia el servidor con:
echo    php artisan serve
echo.
echo 2. Abre en tu navegador:
echo    http://localhost:8000
echo.
echo 3. Credenciales de prueba:
echo    Email: admin@iglesia.local
echo    Contraseña: password
echo.
pause
