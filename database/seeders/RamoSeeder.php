<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ramo;

class RamoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ramos = [
            [
                'nombre' => 'Vehículo',
                'codigo' => 'VEHICULO',
                'descripcion' => 'Seguros para vehículos automotores',
                'activo' => true
            ],
            [
                'nombre' => 'Gasto Médico',
                'codigo' => 'GASTO_MEDICO',
                'descripcion' => 'Seguros de salud y gastos médicos',
                'activo' => true
            ],
            [
                'nombre' => 'Incendio',
                'codigo' => 'INCENDIO',
                'descripcion' => 'Seguros contra incendio y riesgos conexos',
                'activo' => true
            ],
            [
                'nombre' => 'Vida',
                'codigo' => 'VIDA',
                'descripcion' => 'Seguros de vida individual y colectivo',
                'activo' => true
            ],
            [
                'nombre' => 'Accidente Personal',
                'codigo' => 'ACCIDENTE_PERSONAL',
                'descripcion' => 'Seguros contra accidentes personales',
                'activo' => true
            ],
            [
                'nombre' => 'Responsabilidad Civil',
                'codigo' => 'RC',
                'descripcion' => 'Seguros de responsabilidad civil general',
                'activo' => true
            ],
            [
                'nombre' => 'Transporte',
                'codigo' => 'TRANSPORTE',
                'descripcion' => 'Seguros de transporte de mercancías',
                'activo' => true
            ],
            [
                'nombre' => 'Robo',
                'codigo' => 'ROBO',
                'descripcion' => 'Seguros contra robo y hurto',
                'activo' => true
            ]
        ];

        foreach ($ramos as $ramo) {
            Ramo::create($ramo);
        }
    }
}
