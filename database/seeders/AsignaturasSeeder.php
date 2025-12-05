<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asignatura;

class AsignaturaSeeder extends Seeder
{
    public function run(): void
    {
        Asignatura::create(['nombre' => 'Matemáticas', 'nivel' => 'Inicial']);
        Asignatura::create(['nombre' => 'Programación', 'nivel' => 'Intermedio']);
        Asignatura::create(['nombre' => 'Bases de Datos', 'nivel' => 'Avanzado']);
    }
}
