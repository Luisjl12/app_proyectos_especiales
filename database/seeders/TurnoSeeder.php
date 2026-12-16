<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Turno; 
use Illuminate\Database\Seeder;

class TurnoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $turnos= [
            'Matutino', 
            'Vespertino', 
            'Nocturno', 
            'Discontinuo', 
            'Continuo (Tiempo completo)', 
            'Continuo (Jornada  ampliada)', 
        ]; 

        foreach ($turnos as $turno) {
            Turno::firstOrCreate(['nombre' => $turno]);
        }
    }
}
