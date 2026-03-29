<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@iglesia.local',
            'password' => Hash::make('password'),
            'rol' => 'admin',
            'activo' => true,
        ]);

        // Tesorero
        User::create([
            'name' => 'Tesorero',
            'email' => 'tesorero@iglesia.local',
            'password' => Hash::make('password'),
            'rol' => 'tesorero',
            'activo' => true,
        ]);
    }
}
