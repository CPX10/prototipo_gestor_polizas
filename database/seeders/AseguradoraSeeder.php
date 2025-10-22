<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aseguradora;

class AseguradoraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aseguradoras = [
            [
                'nombre' => 'Rimac Seguros',
                'codigo' => 'RIMAC',
                'descripcion' => 'Una de las principales aseguradoras del país',
                'activa' => true
            ],
            [
                'nombre' => 'Pacífico Seguros',
                'codigo' => 'PACIFICO',
                'descripcion' => 'Aseguradora líder en el mercado peruano',
                'activa' => true
            ],
            [
                'nombre' => 'La Positiva Seguros',
                'codigo' => 'POSITIVA',
                'descripcion' => 'Aseguradora con amplia cobertura nacional',
                'activa' => true
            ],
            [
                'nombre' => 'Interseguro',
                'codigo' => 'INTERSEGURO',
                'descripcion' => 'Especializada en seguros corporativos',
                'activa' => true
            ],
            [
                'nombre' => 'Mapfre Perú',
                'codigo' => 'MAPFRE',
                'descripcion' => 'Aseguradora internacional con presencia en Perú',
                'activa' => true
            ],
            [
                'nombre' => 'HDI Seguros',
                'codigo' => 'HDI',
                'descripcion' => 'Especializada en seguros de vehículos',
                'activa' => true
            ],
            [
                'nombre' => 'Chubb Seguros',
                'codigo' => 'CHUBB',
                'descripcion' => 'Aseguradora global con operaciones en Perú',
                'activa' => true
            ],
            [
                'nombre' => 'Seguros Sura',
                'codigo' => 'SURA',
                'descripcion' => 'Aseguradora con enfoque en seguros de vida',
                'activa' => true
            ]
        ];

        foreach ($aseguradoras as $aseguradora) {
            Aseguradora::create($aseguradora);
        }
    }
}
