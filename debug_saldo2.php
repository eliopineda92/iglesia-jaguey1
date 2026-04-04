<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Movimiento;

// Verificar todos los meses
echo "Saldo final de CONSEJO LOCAL por mes:\n";
echo str_repeat("=", 60) . "\n";

for ($mes = 1; $mes <= 12; $mes++) {
    $ultimo = Movimiento::where('mes', $mes)
        ->where('anio', 2026)
        ->where('departamento', 'Consejo Local')
        ->orderBy('fecha', 'desc')
        ->orderBy('id', 'desc')
        ->first();
    
    if ($ultimo) {
        $meses = [1=>'Enero', 2=>'Febrero', 3=>'Marzo', 4=>'Abril', 5=>'Mayo', 6=>'Junio', 7=>'Julio', 8=>'Agosto', 9=>'Septiembre', 10=>'Octubre', 11=>'Noviembre', 12=>'Diciembre'];
        echo sprintf("%-12s: %.2f\n", $meses[$mes], $ultimo->saldo);
    }
}
