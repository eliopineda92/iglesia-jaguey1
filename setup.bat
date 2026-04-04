@echo off
REM Script para ejecutar migraciones en Laragon
REM Auto-detecta la versión de PHP disponible

cls
echo.
echo ================================
echo Iglesia El Jaguey - Setup Script
echo ================================
echo.

REM Detectar PHP automáticamente
set PHP_PATH=

REM Intenta PHP 8.4 primero
if exist "C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe" (
    set "PHP_PATH=C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe"
    echo Detectado: PHP 8.4.12
    goto php_found
)

REM Intenta PHP 8.3
if exist "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" (
    set "PHP_PATH=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe"
    echo Detectado: PHP 8.3.30
    goto php_found
)

REM Si no encuentra nada, busca en cualquier carpeta php
for /d %%i in (C:\laragon\bin\php\*) do (
    if exist "%%i\php.exe" (
        set "PHP_PATH=%%i\php.exe"
        echo Detectado: PHP en %%i
        goto php_found
    )
)

:php_found
if "%PHP_PATH%"=="" (
    echo.
    echo Error: PHP no encontrado en Laragon
    echo Verifica que Laragon está instalado correctamente
    echo.
    echo Búsqueda en: C:\laragon\bin\php\
    dir C:\laragon\bin\php\
    echo.
    pause
    exit /b 1
)

echo PHP Path: %PHP_PATH%
echo.

REM Ir a la carpeta del proyecto
cd /d C:\laragon\www\iglesia-jaguey

if not exist "artisan" (
    echo Error: No estamos en la carpeta correcta del proyecto
    echo Carpeta actual: %cd%
    pause
    exit /b 1
)

echo Carpeta: %cd%
echo.

REM Paso 1: Migraciones
echo.
echo [1/3] Ejecutando migraciones...
echo.
call "%PHP_PATH%" artisan migrate --force
if errorlevel 1 (
    echo Error en migraciones
)

REM Paso 2: Seeders
echo.
echo [2/3] Ejecutando seeders (esto crea los usuarios y datos)...
echo.
call "%PHP_PATH%" artisan db:seed --force
if errorlevel 1 (
    echo Error en seeders
)

REM Paso 3: Caché
echo.
echo [3/3] Limpiando caché...
echo.
call "%PHP_PATH%" artisan cache:clear
call "%PHP_PATH%" artisan config:clear

REM Resultado
echo.
echo ================================
echo COMPLETADO!
echo ================================
echo.
echo Abre tu navegador en:
echo http://localhost:8000
echo.
echo Credenciales:
echo Email: admin@iglesia.local
echo Password: password
echo.
pause
