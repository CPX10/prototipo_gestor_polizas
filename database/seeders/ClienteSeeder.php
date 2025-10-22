<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;
use App\Models\Poliza;
use App\Models\Aseguradora;
use App\Models\Ramo;
use App\Models\EstadoPago;
use Carbon\Carbon;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = [
            // Clientes Persona Natural
            [
                'nombre_razon_social' => 'Juan Carlos Pérez García',
                'dni_ruc' => '12345678',
                'email' => 'juan.perez@email.com',
                'telefono' => '987654321',
                'direccion' => 'Av. Principal 123, Lima',
                'tipo' => 'persona'
            ],
            [
                'nombre_razon_social' => 'María Elena Rodríguez López',
                'dni_ruc' => '87654321',
                'email' => 'maria.rodriguez@email.com',
                'telefono' => '987654322',
                'direccion' => 'Jr. Los Olivos 456, Lima',
                'tipo' => 'persona'
            ],
            [
                'nombre_razon_social' => 'Carlos Alberto Mendoza Silva',
                'dni_ruc' => '11223344',
                'email' => 'carlos.mendoza@email.com',
                'telefono' => '987654323',
                'direccion' => 'Av. Javier Prado 789, Lima',
                'tipo' => 'persona'
            ],
            [
                'nombre_razon_social' => 'Ana Patricia Flores Torres',
                'dni_ruc' => '55667788',
                'email' => 'ana.flores@email.com',
                'telefono' => '987654324',
                'direccion' => 'Calle Las Flores 321, Lima',
                'tipo' => 'persona'
            ],
            [
                'nombre_razon_social' => 'Roberto Miguel Vargas Castro',
                'dni_ruc' => '99887766',
                'email' => 'roberto.vargas@email.com',
                'telefono' => '987654325',
                'direccion' => 'Av. Arequipa 654, Lima',
                'tipo' => 'persona'
            ],
            
            // Clientes Empresa
            [
                'nombre_razon_social' => 'Constructora San Martín S.A.C.',
                'dni_ruc' => '20123456789',
                'email' => 'contacto@sanmartin.com',
                'telefono' => '987654326',
                'direccion' => 'Av. Industrial 1234, Lima',
                'tipo' => 'empresa'
            ],
            [
                'nombre_razon_social' => 'Distribuidora El Sol S.R.L.',
                'dni_ruc' => '20987654321',
                'email' => 'ventas@elsol.com',
                'telefono' => '987654327',
                'direccion' => 'Jr. Comercio 567, Lima',
                'tipo' => 'empresa'
            ],
            [
                'nombre_razon_social' => 'Servicios Generales Lima S.A.',
                'dni_ruc' => '20111222333',
                'email' => 'info@servicioslima.com',
                'telefono' => '987654328',
                'direccion' => 'Av. Universitaria 890, Lima',
                'tipo' => 'empresa'
            ],
            [
                'nombre_razon_social' => 'Restaurante La Tradición E.I.R.L.',
                'dni_ruc' => '20444555666',
                'email' => 'reservas@latradicion.com',
                'telefono' => '987654329',
                'direccion' => 'Calle Real 234, Lima',
                'tipo' => 'empresa'
            ],
            [
                'nombre_razon_social' => 'Transportes Rápidos del Norte S.A.C.',
                'dni_ruc' => '20777888999',
                'email' => 'logistica@rapidosnorte.com',
                'telefono' => '987654330',
                'direccion' => 'Av. Panamericana Norte 1234, Lima',
                'tipo' => 'empresa'
            ]
        ];

        foreach ($clientes as $clienteData) {
            Cliente::create($clienteData);
        }

        // Crear pólizas de ejemplo
        $this->crearPolizasEjemplo();
    }

    private function crearPolizasEjemplo()
    {
        $clientes = Cliente::all();
        $aseguradoras = Aseguradora::all();
        $ramos = Ramo::all();
        $estadosPago = EstadoPago::all();

        $polizasEjemplo = [
            // Pólizas para clientes persona
            [
                'cliente_id' => $clientes->where('tipo', 'persona')->first()->id,
                'numero_poliza' => 'POL-2024-001',
                'fecha_inicio' => Carbon::now()->subMonths(6),
                'fecha_vencimiento' => Carbon::now()->addMonths(6),
                'prima' => 1200.00,
                'observaciones' => 'Póliza de vehículo con cobertura completa'
            ],
            [
                'cliente_id' => $clientes->where('tipo', 'persona')->skip(1)->first()->id,
                'numero_poliza' => 'POL-2024-002',
                'fecha_inicio' => Carbon::now()->subMonths(3),
                'fecha_vencimiento' => Carbon::now()->addMonths(9),
                'prima' => 800.00,
                'observaciones' => 'Seguro de gastos médicos individual'
            ],
            [
                'cliente_id' => $clientes->where('tipo', 'persona')->skip(2)->first()->id,
                'numero_poliza' => 'POL-2024-003',
                'fecha_inicio' => Carbon::now()->subMonths(1),
                'fecha_vencimiento' => Carbon::now()->addMonths(11),
                'prima' => 500.00,
                'observaciones' => 'Seguro de vida con ahorro'
            ],
            
            // Pólizas para empresas
            [
                'cliente_id' => $clientes->where('tipo', 'empresa')->first()->id,
                'numero_poliza' => 'POL-2024-004',
                'fecha_inicio' => Carbon::now()->subMonths(4),
                'fecha_vencimiento' => Carbon::now()->addMonths(8),
                'prima' => 5000.00,
                'observaciones' => 'Póliza colectiva de salud para empleados'
            ],
            [
                'cliente_id' => $clientes->where('tipo', 'empresa')->skip(1)->first()->id,
                'numero_poliza' => 'POL-2024-005',
                'fecha_inicio' => Carbon::now()->subMonths(2),
                'fecha_vencimiento' => Carbon::now()->addMonths(10),
                'prima' => 3000.00,
                'observaciones' => 'Seguro de transporte de mercancías'
            ],
            [
                'cliente_id' => $clientes->where('tipo', 'empresa')->skip(2)->first()->id,
                'numero_poliza' => 'POL-2024-006',
                'fecha_inicio' => Carbon::now()->subMonths(5),
                'fecha_vencimiento' => Carbon::now()->addMonths(7),
                'prima' => 2500.00,
                'observaciones' => 'Seguro contra incendio para instalaciones'
            ],
            
            // Pólizas próximas a vencer
            [
                'cliente_id' => $clientes->where('tipo', 'persona')->skip(3)->first()->id,
                'numero_poliza' => 'POL-2024-007',
                'fecha_inicio' => Carbon::now()->subMonths(11),
                'fecha_vencimiento' => Carbon::now()->addDays(15),
                'prima' => 900.00,
                'observaciones' => 'Póliza próxima a vencer'
            ],
            [
                'cliente_id' => $clientes->where('tipo', 'empresa')->skip(3)->first()->id,
                'numero_poliza' => 'POL-2024-008',
                'fecha_inicio' => Carbon::now()->subMonths(11),
                'fecha_vencimiento' => Carbon::now()->addDays(25),
                'prima' => 4000.00,
                'observaciones' => 'Seguro colectivo próximo a vencer'
            ],
            
            // Pólizas vencidas
            [
                'cliente_id' => $clientes->where('tipo', 'persona')->skip(4)->first()->id,
                'numero_poliza' => 'POL-2024-009',
                'fecha_inicio' => Carbon::now()->subMonths(13),
                'fecha_vencimiento' => Carbon::now()->subDays(10),
                'prima' => 750.00,
                'observaciones' => 'Póliza vencida - requiere renovación'
            ],
            [
                'cliente_id' => $clientes->where('tipo', 'empresa')->skip(4)->first()->id,
                'numero_poliza' => 'POL-2024-010',
                'fecha_inicio' => Carbon::now()->subMonths(13),
                'fecha_vencimiento' => Carbon::now()->subDays(5),
                'prima' => 3500.00,
                'observaciones' => 'Seguro empresarial vencido'
            ]
        ];

        foreach ($polizasEjemplo as $polizaData) {
            $polizaData['aseguradora_id'] = $aseguradoras->random()->id;
            $polizaData['ramo_id'] = $ramos->random()->id;
            $polizaData['estado_pago_id'] = $estadosPago->random()->id;
            
            Poliza::create($polizaData);
        }
    }
}
