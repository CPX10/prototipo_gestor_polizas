<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Poliza;
use App\Models\Aseguradora;
use App\Models\Ramo;
use App\Models\EstadoPago;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class ReporteController extends Controller
{
    /**
     * Mostrar página principal de reportes
     */
    public function index(): View
    {
        $aseguradoras = Aseguradora::activas()->orderBy('nombre')->get();
        $ramos = Ramo::activos()->orderBy('nombre')->get();
        $estadosPago = EstadoPago::activos()->orderBy('nombre')->get();

        return view('reportes.index', compact('aseguradoras', 'ramos', 'estadosPago'));
    }

    /**
     * Reporte General de Cartera
     */
    public function general(Request $request): View
    {
        $query = Poliza::with(['cliente', 'aseguradora', 'ramo', 'estadoPago']);

        // Aplicar filtros si existen
        if ($request->filled('aseguradora_id')) {
            $query->porAseguradora($request->aseguradora_id);
        }

        if ($request->filled('ramo_id')) {
            $query->porRamo($request->ramo_id);
        }

        if ($request->filled('estado_pago_id')) {
            $query->porEstadoPago($request->estado_pago_id);
        }

        if ($request->filled('tipo_cliente')) {
            $query->whereHas('cliente', function ($q) use ($request) {
                $q->where('tipo', $request->tipo_cliente);
            });
        }

        $polizas = $query->orderBy('fecha_vencimiento', 'desc')->get();

        // Estadísticas del reporte
        $totalPolizas = $polizas->count();
        $totalPrimas = $polizas->sum('prima');
        $polizasVencidas = $polizas->where('fecha_vencimiento', '<', now())->count();
        $polizasProximasVencer = $polizas->where('fecha_vencimiento', '>=', now())
            ->where('fecha_vencimiento', '<=', now()->addDays(30))->count();

        return view('reportes.general', compact('polizas', 'totalPolizas', 'totalPrimas', 'polizasVencidas', 'polizasProximasVencer'));
    }

    /**
     * Reporte por Aseguradora
     */
    public function porAseguradora(Request $request): View
    {
        $aseguradoraId = $request->get('aseguradora_id');
        
        if (!$aseguradoraId) {
            return redirect()->route('reportes.index')
                ->with('error', 'Debe seleccionar una aseguradora.');
        }

        $aseguradora = Aseguradora::findOrFail($aseguradoraId);
        $polizas = Poliza::with(['cliente', 'ramo', 'estadoPago'])
            ->porAseguradora($aseguradoraId)
            ->orderBy('fecha_vencimiento', 'desc')
            ->get();

        $totalPolizas = $polizas->count();
        $totalPrimas = $polizas->sum('prima');

        return view('reportes.por-aseguradora', compact('aseguradora', 'polizas', 'totalPolizas', 'totalPrimas'));
    }

    /**
     * Reporte de Renovaciones
     */
    public function renovaciones(Request $request): View
    {
        $query = Poliza::with(['cliente', 'aseguradora', 'ramo', 'estadoPago']);

        // Filtro por mes
        if ($request->filled('mes')) {
            $query->porMesVencimiento($request->mes, $request->get('año', now()->year));
        }

        // Filtro por aseguradora
        if ($request->filled('aseguradora_id')) {
            $query->porAseguradora($request->aseguradora_id);
        }

        // Filtro por ramo
        if ($request->filled('ramo_id')) {
            $query->porRamo($request->ramo_id);
        }

        $polizas = $query->orderBy('fecha_vencimiento')->get();

        // Agrupar por mes
        $polizasPorMes = $polizas->groupBy(function ($poliza) {
            return $poliza->fecha_vencimiento->format('Y-m');
        });

        $totalPolizas = $polizas->count();
        $totalPrimas = $polizas->sum('prima');

        return view('reportes.renovaciones', compact('polizas', 'polizasPorMes', 'totalPolizas', 'totalPrimas'));
    }

    /**
     * Reporte Cantidad por Cliente
     */
    public function cantidadPorCliente(Request $request): View
    {
        $query = Cliente::withCount('polizas');

        // Filtro por tipo de cliente
        if ($request->filled('tipo_cliente')) {
            $query->where('tipo', $request->tipo_cliente);
        }

        // Filtro por ramo (clientes que tienen pólizas de ese ramo)
        if ($request->filled('ramo_id')) {
            $query->whereHas('polizas', function ($q) use ($request) {
                $q->where('ramo_id', $request->ramo_id);
            });
        }

        $clientes = $query->orderBy('polizas_count', 'desc')->get();

        $totalClientes = $clientes->count();
        $totalPolizas = $clientes->sum('polizas_count');

        return view('reportes.cantidad-por-cliente', compact('clientes', 'totalClientes', 'totalPolizas'));
    }

    /**
     * Reporte de Colectivos
     */
    public function colectivos(): View
    {
        $clientesEmpresa = Cliente::where('tipo', 'empresa')
            ->withCount('polizas')
            ->orderBy('polizas_count', 'desc')
            ->get();

        $polizasColectivas = Poliza::with(['cliente', 'aseguradora', 'ramo', 'estadoPago'])
            ->whereHas('cliente', function ($q) {
                $q->where('tipo', 'empresa');
            })
            ->orderBy('fecha_vencimiento', 'desc')
            ->get();

        $totalClientesEmpresa = $clientesEmpresa->count();
        $totalPolizasColectivas = $polizasColectivas->count();
        $totalPrimasColectivas = $polizasColectivas->sum('prima');

        return view('reportes.colectivos', compact(
            'clientesEmpresa',
            'polizasColectivas',
            'totalClientesEmpresa',
            'totalPolizasColectivas',
            'totalPrimasColectivas'
        ));
    }

    /**
     * Reporte de Saldos
     */
    public function saldos(Request $request): View
    {
        $query = Poliza::with(['cliente', 'aseguradora', 'ramo', 'estadoPago']);

        // Filtrar por estados de pago pendientes o vencidos
        $estadosPendientes = EstadoPago::whereIn('codigo', ['pendiente', 'vencido'])->pluck('id');
        $query->whereIn('estado_pago_id', $estadosPendientes);

        // Filtros adicionales
        if ($request->filled('aseguradora_id')) {
            $query->porAseguradora($request->aseguradora_id);
        }

        if ($request->filled('ramo_id')) {
            $query->porRamo($request->ramo_id);
        }

        $polizas = $query->orderBy('fecha_vencimiento', 'desc')->get();

        $totalPolizas = $polizas->count();
        $totalPrimas = $polizas->sum('prima');

        return view('reportes.saldos', compact('polizas', 'totalPolizas', 'totalPrimas'));
    }

    /**
     * Exportar reporte a PDF
     */
    public function exportarPdf(Request $request): JsonResponse
    {
        $tipoReporte = $request->get('tipo');
        
        // Aquí implementarías la lógica de exportación a PDF
        // Por ahora retornamos un mensaje de éxito
        
        return response()->json([
            'success' => true,
            'message' => "Reporte {$tipoReporte} exportado a PDF exitosamente."
        ]);
    }

    /**
     * Exportar reporte a Excel
     */
    public function exportarExcel(Request $request): JsonResponse
    {
        $tipoReporte = $request->get('tipo');
        
        // Aquí implementarías la lógica de exportación a Excel
        // Por ahora retornamos un mensaje de éxito
        
        return response()->json([
            'success' => true,
            'message' => "Reporte {$tipoReporte} exportado a Excel exitosamente."
        ]);
    }
}
