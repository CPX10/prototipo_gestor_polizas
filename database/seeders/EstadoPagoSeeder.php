<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EstadoPago;

class EstadoPagoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            [
                'nombre' => 'Pagado',
                'codigo' => 'pagado',
                'color' => '#28a745',
                'activo' => true
            ],
            [
                'nombre' => 'Pendiente',
                'codigo' => 'pendiente',
                'color' => '#ffc107',
                'activo' => true
            ],
            [
                'nombre' => 'Vencido',
                'codigo' => 'vencido',
                'color' => '#dc3545',
                'activo' => true
            ],
            [
                'nombre' => 'Cancelado',
                'codigo' => 'cancelado',
                'color' => '#6c757d',
                'activo' => true
            ],
            [
                'nombre' => 'En Proceso',
                'codigo' => 'en_proceso',
                'color' => '#17a2b8',
                'activo' => true
            ]
        ];

        foreach ($estados as $estado) {
            EstadoPago::create($estado);
        }
    }
}
