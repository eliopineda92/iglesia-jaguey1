<?php

namespace Database\Seeders;

use App\Models\Departamento;
use Illuminate\Database\Seeder;

class DepartamentoSeeder extends Seeder
{
    public function run(): void
    {
        $departamentos = [
            [
                'nombre' => 'Cultos Generales',
                'descripcion' => 'Fondo general de la iglesia',
                'saldo_inicial' => 1675.08,
            ],
            [
                'nombre' => 'Femenil',
                'descripcion' => 'Departamento femenil',
                'saldo_inicial' => 115.00,
            ],
            [
                'nombre' => 'Juvenil',
                'descripcion' => 'Departamento de jóvenes',
                'saldo_inicial' => 50.00,
            ],
            [
                'nombre' => 'Construcción',
                'descripcion' => 'Fondo para construcción',
                'saldo_inicial' => 1320.00,
            ],
            [
                'nombre' => 'Gobierno Ejecutivo',
                'descripcion' => '50% de diezmos para G.E.',
                'saldo_inicial' => 0.00,
            ],
        ];

        foreach ($departamentos as $depto) {
            Departamento::create($depto);
        }
    }
}
