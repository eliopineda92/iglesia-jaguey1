<?php

namespace Database\Seeders;

use App\Models\Movimiento;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MovimientoSeeder extends Seeder
{
    public function run(): void
    {
        // Crear movimientos de prueba para enero 2026
        // Distribuidos entre diferentes departamentos
        
        $movimientos = [
            // Consejo Local
            [
                'fecha' => Carbon::parse('2026-01-05'),
                'detalle' => '100% DE DIEZMO DEL MES',
                'debe' => 100.00,
                'haber' => 0,
                'tipo' => 'Ingreso',
                'categoria' => 'Diezmo',
                'departamento' => 'Consejo Local',
            ],
            [
                'fecha' => Carbon::parse('2026-01-07'),
                'detalle' => '50% DE DIEZMO PARA GOBIERNO',
                'debe' => 0,
                'haber' => 50.00,
                'tipo' => 'Egreso',
                'categoria' => 'Diezmo',
                'departamento' => 'Consejo Local',
            ],
            // Femenil
            [
                'fecha' => Carbon::parse('2026-01-10'),
                'detalle' => 'OFRENDA DE HNA. MARIA',
                'debe' => 50.00,
                'haber' => 0,
                'tipo' => 'Ingreso',
                'categoria' => 'Ofrenda',
                'departamento' => 'Femenil',
            ],
            [
                'fecha' => Carbon::parse('2026-01-12'),
                'detalle' => 'COMPRA DE MATERIALES',
                'debe' => 0,
                'haber' => 30.00,
                'tipo' => 'Egreso',
                'categoria' => 'Gasto',
                'departamento' => 'Femenil',
            ],
            // Infantil
            [
                'fecha' => Carbon::parse('2026-01-15'),
                'detalle' => 'OFRENDA PARA ROPA',
                'debe' => 30.00,
                'haber' => 0,
                'tipo' => 'Ingreso',
                'categoria' => 'Ofrenda',
                'departamento' => 'Infantil',
            ],
            // Construcción
            [
                'fecha' => Carbon::parse('2026-01-18'),
                'detalle' => 'PAGO DE MATERIALES',
                'debe' => 0,
                'haber' => 21.00,
                'tipo' => 'Egreso',
                'categoria' => 'Gasto',
                'departamento' => 'Construcción',
            ],
            // Juvenil
            [
                'fecha' => Carbon::parse('2026-01-20'),
                'detalle' => 'DIEZMO ADICIONAL',
                'debe' => 48.00,
                'haber' => 0,
                'tipo' => 'Ingreso',
                'categoria' => 'Diezmo',
                'departamento' => 'Juvenil',
            ],
        ];

        // Crear los movimientos con saldo calculado por departamento
        $departamentos_saldos = [];
        
        foreach ($movimientos as $mov) {
            $dept = $mov['departamento'];
            
            // Inicializar saldo anterior para este departamento si no existe
            if (!isset($departamentos_saldos[$dept])) {
                $departamentos_saldos[$dept] = 0;
            }
            
            // Calcular nuevo saldo
            $departamentos_saldos[$dept] = $departamentos_saldos[$dept] + $mov['debe'] - $mov['haber'];
            
            Movimiento::create([
                'fecha' => $mov['fecha'],
                'detalle' => $mov['detalle'],
                'debe' => $mov['debe'],
                'haber' => $mov['haber'],
                'saldo' => $departamentos_saldos[$dept],
                'tipo' => $mov['tipo'],
                'categoria' => $mov['categoria'],
                'departamento' => $mov['departamento'],
                'mes' => $mov['fecha']->month,
                'anio' => $mov['fecha']->year,
                'created_by' => 1, // Usuario administrador
            ]);
        }
    }
}
