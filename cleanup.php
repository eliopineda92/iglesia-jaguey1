<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

// Usar el container de Laravel
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Movimiento;

echo "Buscando movimientos de enero 2026...\n";

$movimientos = Movimiento::where('mes', 1)->where('anio', 2026)->get();

echo "Total de movimientos en enero 2026: " . $movimientos->count() . "\n\n";

if ($movimientos->count() > 0) {
    foreach ($movimientos as $mov) {
        echo "ID: {$mov->id} | Fecha: {$mov->fecha} | Detalle: {$mov->detalle} | Debe: {$mov->debe} | Haber: {$mov->haber} | Saldo: {$mov->saldo}\n";
    }
    
    echo "\n\nEliminando " . $movimientos->count() . " movimientos de enero 2026...\n";
    
    Movimiento::where('mes', 1)->where('anio', 2026)->delete();
    
    echo "✓ Movimientos de enero 2026 eliminados.\n";
} else {
    echo "No hay movimientos en enero 2026.\n";
}

// Mostrar movimientos actuales
echo "\n\nMovimientos actuales por mes/año:\n";
$resumen = Movimiento::selectRaw('mes, anio, COUNT(*) as total, SUM(debe) as debe_sum, SUM(haber) as haber_sum')
    ->groupBy('mes', 'anio')
    ->orderBy('anio', 'asc')
    ->orderBy('mes', 'asc')
    ->get();

foreach ($resumen as $r) {
    $nombreMes = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    ];
    echo "{$nombreMes[$r->mes]} {$r->anio}: {$r->total} movimientos | Debe: ${$r->debe_sum} | Haber: ${$r->haber_sum}\n";
}
