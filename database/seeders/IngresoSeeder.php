<?php

namespace Database\Seeders;

use App\Models\Ingreso;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class IngresoSeeder extends Seeder
{
    public function run(): void
    {
        $tesorero = User::where('rol', 'tesorero')->first();

        $ingresos = [
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'OFRENDAS DE CULTOS',
                'tipo' => 'ofrenda',
                'monto' => 152.30,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => '100% DIEZMOS RECAUDADOS EN EL MES',
                'tipo' => 'diezmo',
                'monto' => 141.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'VIANDA PANES CON POLLO',
                'tipo' => 'vianda',
                'monto' => 80.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'VIANDA, PRO CONSTRUCCION',
                'tipo' => 'vianda',
                'monto' => 586.45,
                'created_by' => $tesorero->id,
                'departamento_id' => 4,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 28),
                'descripcion' => 'OFRENDAS DEPTO FEMENIL',
                'tipo' => 'ofrenda',
                'monto' => 12.00,
                'created_by' => $tesorero->id,
                'departamento_id' => 2,
            ],
        ];

        foreach ($ingresos as $ingreso) {
            Ingreso::create($ingreso);
        }
    }
}
