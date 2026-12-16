<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class, 
            TurnoSeeder::class,
            NivelEducativoSeeder::class, 
            SostenimientoSeeder::class,
            MunicipioLocalidadSeeder::class, 
            UserSeeder::class,
        ]);

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User', 'password' => bcrypt('password'),
                'password'=> bcrypt('password'),
                'role_id'=>Role::where('nombre', 'Administrador')->value('id')
            ]
        );
    }
}
