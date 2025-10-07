<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tarea;

class TareaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tarea::create([
            'titulo' => 'Aprender Laravel',
            'completada' => false,
        ]);

        Tarea::create([
            'titulo' => 'Terminar el proyecto final',
            'completada' => false,
        ]);

        Tarea::create([
            'titulo' => 'Revisar código y limpiar errores',
            'completada' => true,
        ]);
    }
}
