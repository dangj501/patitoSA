<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@test.com',
            'password' => Hash::make('12345678'),
            'status' => 'activo',
        ]);

        User::create([
            'name' => 'Usuario Inactivo',
            'email' => 'inactivo@test.com',
            'password' => Hash::make('12345678'),
            'status' => 'inactivo',
        ]);
    }
}

