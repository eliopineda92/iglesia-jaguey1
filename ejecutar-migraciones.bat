@echo off
cd /d "C:\laragon\www\iglesia-jaguey"
echo Ejecutando migraciones...
call php artisan migrate
echo.
echo Sembrando datos de prueba...
call php artisan db:seed
echo.
echo Compilando assets...
call npm run build
echo.
echo ✅ Proceso completado!
pause
