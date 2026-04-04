<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Movimiento;

// Verificar Enero
echo "Movimientos de ENERO 2026:\n";
echo str_repeat("=", 80) . "\n";

$movimientos = Movimiento::where('mes', 1)
    ->where('anio', 2026)
    ->orderBy('departamento')
    ->orderBy('fecha')
    ->get();

foreach ($movimientos as $mov) {
    echo sprintf("%-20s | %s | Saldo: %.2f\n", $mov->departamento, $mov->fecha, $mov->saldo);
}

if ($movimientos->isEmpty()) {
    echo "SIN MOVIMIENTOS EN ENERO 2026\n";
}
