# Script para ejecutar migraciones en Laragon
# Auto-detecta la versión de PHP

Write-Host "================================" -ForegroundColor Green
Write-Host "Iglesia El Jaguey - Setup Script" -ForegroundColor Green
Write-Host "================================" -ForegroundColor Green

# Detectar PHP automáticamente
$phpPath = $null

# Buscar PHP 8.4
if (Test-Path "C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe") {
    $phpPath = "C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe"
    Write-Host "`n✅ Detectado: PHP 8.4.12" -ForegroundColor Green
}
# Buscar PHP 8.3
elseif (Test-Path "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe") {
    $phpPath = "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe"
    Write-Host "`n✅ Detectado: PHP 8.3.30" -ForegroundColor Green
}
# Buscar cualquier PHP
else {
    $phpDirs = Get-ChildItem -Path "C:\laragon\bin\php" -Directory -ErrorAction SilentlyContinue
    foreach ($dir in $phpDirs) {
        $phpExe = Join-Path $dir.FullName "php.exe"
        if (Test-Path $phpExe) {
            $phpPath = $phpExe
            Write-Host "`n✅ Detectado: PHP en $($dir.Name)" -ForegroundColor Green
            break
        }
    }
}

if (-not $phpPath) {
    Write-Host "`n❌ Error: PHP no encontrado en Laragon" -ForegroundColor Red
    Write-Host "Verifica que Laragon está instalado correctamente" -ForegroundColor Red
    Write-Host "`nDirectorios encontrados:" -ForegroundColor Yellow
    Get-ChildItem -Path "C:\laragon\bin\php" -Directory -ErrorAction SilentlyContinue | ForEach-Object { Write-Host $_.Name }
    Read-Host "Presiona Enter para salir"
    exit 1
}

# Cambiar a directorio del proyecto
Set-Location "C:\laragon\www\iglesia-jaguey"

if (-not (Test-Path "artisan")) {
    Write-Host "`n❌ Error: No estamos en la carpeta correcta del proyecto" -ForegroundColor Red
    Write-Host "Carpeta actual: $(Get-Location)" -ForegroundColor Red
    Read-Host "Presiona Enter para salir"
    exit 1
}

Write-Host "`n📁 Carpeta: $(Get-Location)" -ForegroundColor Cyan
Write-Host "🐘 PHP: $phpPath" -ForegroundColor Cyan

# Paso 1: Migraciones
Write-Host "`n[1/4] Ejecutando migraciones..." -ForegroundColor Yellow
& $phpPath artisan migrate --force

# Paso 2: Seeders
Write-Host "`n[2/4] Ejecutando seeders..." -ForegroundColor Yellow
& $phpPath artisan db:seed --force

# Paso 3: Caché
Write-Host "`n[3/4] Limpiando caché..." -ForegroundColor Yellow
& $phpPath artisan cache:clear
& $phpPath artisan config:clear

# Paso 4: Assets
Write-Host "`n[4/4] Compilando assets..." -ForegroundColor Yellow
npm run build

# Resultado
Write-Host "`n================================" -ForegroundColor Green
Write-Host "✅ COMPLETADO!" -ForegroundColor Green
Write-Host "================================" -ForegroundColor Green
Write-Host "`nAbre tu navegador en:" -ForegroundColor Cyan
Write-Host "http://localhost:8000" -ForegroundColor White
Write-Host "`nCredenciales:" -ForegroundColor Cyan
Write-Host "Email: admin@iglesia.local" -ForegroundColor White
Write-Host "Password: password" -ForegroundColor White
Write-Host ""
Read-Host "Presiona Enter para salir"
