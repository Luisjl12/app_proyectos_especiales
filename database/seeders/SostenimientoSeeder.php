<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sostenimiento; 

class SostenimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sostenimientos=[
            'Federal', 
            'Federal Transferido', 
            'Estatal', 
            'Municipal', 
            'Autónomo', 
            'Particular', 
            'Subsidiado', 
        ]; 

        foreach($sostenimientos as $nombre){
            Sostenimiento::firstOrCreate(['nombre'=>$nombre]);
        }
    }
}
