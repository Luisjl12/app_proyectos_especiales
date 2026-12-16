<?php

namespace Database\Seeders; 

use App\Models\NivelEducativo; 
use Illuminate\Database\Seeder; 

class NivelEducativoSeeder extends Seeder
{
    public function run(): void 
    {
        $niveles= [
            'Inicial', 
            'Preescolar', 
            'Primaria', 
            'Secundaria', 
            'Media Superior', 
            'Superior', 
            'Especial', 
        ]; 

        foreach ($niveles as $nombre){
            NivelEducativo::firstOrCreate(['Nombre'=> $nombre]); 
        }
    }
}
