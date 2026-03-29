<?php

namespace Database\Seeders;

use App\Models\Ofrenda;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class OfrendaSeeder extends Seeder
{
    public function run(): void
    {
        $tesorero = User::where('rol', 'tesorero')->first();

        $ofrendas = [
            [
                'fecha' => Carbon::createFromDate(2026, 2, 1),
                'descripcion' => 'OFRENDA DE ESCUELA SABATICA',
                'tipo' => 'escuela_sabatica',
                'monto' => 45.30,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 8),
                'descripcion' => 'OFRENDA DE CULTO SABADO',
                'tipo' => 'culto_sabado',
                'monto' => 35.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 6),
                'descripcion' => 'OFRENDA DE CULTOS FEMENIL',
                'tipo' => 'femenil',
                'monto' => 12.00,
                'created_by' => $tesorero->id,
                'departamento_id' => 2,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 15),
                'descripcion' => 'OFRENDA DE CULTOS FEMENIL',
                'tipo' => 'femenil',
                'monto' => 3.00,
                'created_by' => $tesorero->id,
                'departamento_id' => 2,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 22),
                'descripcion' => 'OFRENDA DE CULTO JUVENIL',
                'tipo' => 'juvenil',
                'monto' => 57.00,
                'created_by' => $tesorero->id,
                'departamento_id' => 3,
            ],
        ];

        foreach ($ofrendas as $ofrenda) {
            Ofrenda::create($ofrenda);
        }
    }
}
