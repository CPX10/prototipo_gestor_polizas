<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Poliza;
use App\Models\Aseguradora;
use App\Models\Ramo;
use App\Models\EstadoPago;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Mostrar el dashboard principal con estadísticas
     */
    public function index()
    {
        // Estadísticas generales
        $totalClientes = Cliente::count();
        $totalPolizas = Poliza::count();
        $totalPrimas = Poliza::sum('prima');
        $totalAseguradoras = Aseguradora::where('activa', true)->count();

        // Pólizas vencidas
        $polizasVencidas = Poliza::vencidas()->count();
        
        // Pólizas próximas a vencer (30 días)
        $polizasProximasVencer = Poliza::proximasVencer()->count();

        // Clientes por tipo
        $clientesPersona = Cliente::where('tipo', 'persona')->count();
        $clientesEmpresa = Cliente::where('tipo', 'empresa')->count();

        // Top 5 aseguradoras por número de pólizas
        $topAseguradoras = Aseguradora::withCount('polizas')
            ->orderBy('polizas_count', 'desc')
            ->limit(5)
            ->get();

        // Top 5 ramos por número de pólizas
        $topRamos = Ramo::withCount('polizas')
            ->orderBy('polizas_count', 'desc')
            ->limit(5)
            ->get();

        // Pólizas por estado de pago
        $polizasPorEstado = EstadoPago::withCount('polizas')
            ->orderBy('polizas_count', 'desc')
            ->get();

        // Pólizas recientes (últimas 10)
        $polizasRecientes = Poliza::with(['cliente', 'aseguradora', 'ramo', 'estadoPago'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Clientes con más pólizas
        $clientesTopPolizas = Cliente::withCount('polizas')
            ->orderBy('polizas_count', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalClientes',
            'totalPolizas',
            'totalPrimas',
            'totalAseguradoras',
            'polizasVencidas',
            'polizasProximasVencer',
            'clientesPersona',
            'clientesEmpresa',
            'topAseguradoras',
            'topRamos',
            'polizasPorEstado',
            'polizasRecientes',
            'clientesTopPolizas'
        ));
    }
}
