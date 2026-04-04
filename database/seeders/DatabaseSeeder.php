<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            DepartamentoSeeder::class,
            IngresoSeeder::class,
            GastoSeeder::class,
            OfrendaSeeder::class,
            DiezmoSeeder::class,
            MovimientoSeeder::class,
        ]);
    }
}
