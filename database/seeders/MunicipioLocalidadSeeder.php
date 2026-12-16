<?php

namespace Database\Seeders;

use App\Models\Municipio; 
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 

class MunicipioLocalidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ruta= database_path('data/localidades_puebla.csv'); 
        $archivo=fopen($ruta, 'r'); 

        $encabezados= fgetcsv($archivo); 
        $encabezados=array_map(fn ($h)=> trim($h, "\xEF\xBB\xBF \""), $encabezados); 

        $municipios = []; 
        $lote=[]; 

        while (($fila = fgetcsv($archivo)) !== false) {
            $fila = array_map(fn ($v) => mb_convert_encoding($v, 'UTF-8', 'UTF-8, ISO-8859-1'), $fila);
            $dato = array_combine($encabezados, $fila);

            $cveMun = str_pad($dato['CVE_MUN'], 3, '0', STR_PAD_LEFT);

            // Crear el municipio solo la primera vez que aparece
            if (! isset($municipios[$cveMun])) {
                $municipios[$cveMun] = Municipio::firstOrCreate(
                    ['clave' => $cveMun],
                    ['nombre' => $dato['NOM_MUN']]
                )->id;
            }

            $lote[] = [
                'clave'        => str_pad($dato['CVE_LOC'], 4, '0', STR_PAD_LEFT),
                'nombre'       => $dato['NOM_LOC'],
                'municipio_id' => $municipios[$cveMun],
                'created_at'   => now(),
                'updated_at'   => now(),
            ];

            // Insertar de 500 en 500 para no saturar la memoria
            if (count($lote) === 500) {
                DB::table('localidades')->upsert($lote, ['municipio_id', 'clave'], ['nombre', 'updated_at']);
                $lote = [];
            }
        }

        if ($lote){
            DB::table('localidades')->upsert($lote, ['municipio_id', 'clave'], ['nombre', 'updated_at']); 
        }

        fclose($archivo); 
    }
}
