<?php

namespace Database\Seeders;

use App\Models\Diezmo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DiezmoSeeder extends Seeder
{
    public function run(): void
    {
        $tesorero = User::where('rol', 'tesorero')->first();

        $diezmos = [
            [
                'fecha' => Carbon::createFromDate(2026, 2, 1),
                'nombre_miembro' => 'LEONIDES ALVAREZ',
                'dui' => null,
                'monto_semana_1' => 0,
                'monto_semana_2' => 0,
                'monto_semana_3' => 0,
                'monto_semana_4' => 20.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 1),
                'nombre_miembro' => 'LUIS MANEL ALVAREZ',
                'dui' => null,
                'monto_semana_1' => 0,
                'monto_semana_2' => 0,
                'monto_semana_3' => 0,
                'monto_semana_4' => 41.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 1),
                'nombre_miembro' => 'FATIMA AVIGAIL ZAVALA',
                'dui' => null,
                'monto_semana_1' => 0,
                'monto_semana_2' => 0,
                'monto_semana_3' => 0,
                'monto_semana_4' => 75.00,
                'created_by' => $tesorero->id,
            ],
            [
                'fecha' => Carbon::createFromDate(2026, 2, 1),
                'nombre_miembro' => 'VALENTINA ALVAREZ',
                'dui' => null,
                'monto_semana_1' => 0,
                'monto_semana_2' => 0,
                'monto_semana_3' => 0,
                'monto_semana_4' => 5.00,
                'created_by' => $tesorero->id,
            ],
        ];

        foreach ($diezmos as $diezmo) {
            Diezmo::create($diezmo);
        }
    }
}
