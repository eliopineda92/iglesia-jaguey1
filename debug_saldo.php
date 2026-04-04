<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Movimiento;

// Obtener últimos movimientos de abril (mes 4) 2026 por departamento
$departamentos = Movimiento::DEPARTAMENTOS;

echo "Últimos movimientos de ABRIL 2026 por departamento:\n";
echo str_repeat("=", 100) . "\n";

foreach ($departamentos as $dept) {
    $ultimo = Movimiento::where('mes', 4)
        ->where('anio', 2026)
        ->where('departamento', $dept)
        ->orderBy('fecha', 'desc')
        ->orderBy('id', 'desc')
        ->first();
    
    if ($ultimo) {
        echo sprintf("%-20s | Fecha: %s | Saldo: %.2f\n", $dept, $ultimo->fecha, $ultimo->saldo);
    } else {
        echo sprintf("%-20s | Sin movimientos\n", $dept);
    }
}

echo str_repeat("=", 100) . "\n";
$saldo_total = 0;
foreach ($departamentos as $dept) {
    $ultimo = Movimiento::where('mes', 4)
        ->where('anio', 2026)
        ->where('departamento', $dept)
        ->orderBy('fecha', 'desc')
        ->orderBy('id', 'desc')
        ->first();
    
    if ($ultimo) {
        $saldo_total += $ultimo->saldo;
    }
}
echo sprintf("TOTAL SALDO ANTERIOR (Mayo): %.2f\n", $saldo_total);
