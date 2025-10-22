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
        // Crear usuario de prueba
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@gestor-polizas.com',
        ]);

        // Ejecutar seeders en orden
        $this->call([
            EstadoPagoSeeder::class,
            AseguradoraSeeder::class,
            RamoSeeder::class,
            ClienteSeeder::class,
        ]);
    }
}
