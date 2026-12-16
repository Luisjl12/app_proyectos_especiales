<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role; 
use App\Models\User; 
use Illuminate\Support\Facades\Hash; 

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuarios=[
            [
                'name'=>'Administrador', 
                'email'=>'admin@app-especiales.test', 
                'rol'=>'Administrador', 
            ], 
            [
                'name'=>'Capturista', 
                'email'=>'capturista@app-especiales.test', 
                'rol'=>'Capturista', 
            ], 
            [
                'name'=>'Consulta', 
                'email'=>'consulta@app-especiales.test', 
                'rol'=>'Consulta', 
            ]
        ]; 

        foreach ($usuarios as $usuario){{
            $role = Role::where('nombre', $usuario['rol'])->firstOrFail();

            User::firstOrCreate(
                ['email' => $usuario['email']],
                [
                    'name'     => $usuario['name'],
                    'password' => Hash::make('password'),
                    'role_id'  => $role->id,
                ]
            );
        }}
    }
}
