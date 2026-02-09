<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empleado;

class EmpleadoSeeder extends Seeder
{
    public function run(): void
    {
        Empleado::create([
            'user_id' => 1,
            'nombre' => 'Juan Pérez',
            'telefono' => '1234567890',
            'email' => 'juan.perez@test.com',
            'calle' => 'Av. Reforma',
            'numero' => '123',
            'colonia' => 'Centro',
            'codigo_postal' => '06000',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'departamento' => 'Tecnología',
            'pais' => 'México',
            'puesto' => 'Desarrollador Backend',
            'fecha_ingreso' => '2023-01-15',
            'status' => 'activo',
        ]);

        Empleado::create([
            'user_id' => 2,
            'nombre' => 'Maria',
            'telefono' => '1234567890',
            'email' => 'juan.perez@test.com',
            'calle' => 'Av. Reforma',
            'numero' => '123',
            'colonia' => 'Centro',
            'codigo_postal' => '06000',
            'ciudad' => 'Ciudad de México',
            'estado' => 'CDMX',
            'departamento' => 'Tecnología',
            'pais' => 'México',
            'puesto' => 'Desarrollador Frontend',
            'fecha_ingreso' => '2023-01-15',
            'status' => 'activo',
        ]);
    }
}
