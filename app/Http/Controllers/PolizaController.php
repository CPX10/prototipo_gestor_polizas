<?php

namespace App\Http\Controllers;

use App\Models\Poliza;
use App\Models\Cliente;
use App\Models\Aseguradora;
use App\Models\Ramo;
use App\Models\EstadoPago;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PolizaController extends Controller
{
    /**
     * Mostrar listado de pólizas
     */
    public function index(Request $request): View
    {
        $query = Poliza::with(['cliente', 'aseguradora', 'ramo', 'estadoPago']);

        // Filtros
        if ($request->filled('aseguradora_id')) {
            $query->porAseguradora($request->aseguradora_id);
        }

        if ($request->filled('ramo_id')) {
            $query->porRamo($request->ramo_id);
        }

        if ($request->filled('estado_pago_id')) {
            $query->porEstadoPago($request->estado_pago_id);
        }

        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
        }

        // Filtro por estado de vencimiento
        if ($request->filled('estado_vencimiento')) {
            switch ($request->estado_vencimiento) {
                case 'vencidas':
                    $query->vencidas();
                    break;
                case 'proximas_vencer':
                    $query->proximasVencer();
                    break;
                case 'vigentes':
                    $query->where('fecha_vencimiento', '>=', now());
                    break;
            }
        }

        $polizas = $query->orderBy('fecha_vencimiento', 'desc')->paginate(15);

        // Datos para los filtros
        $clientes = Cliente::orderBy('nombre_razon_social')->get();
        $aseguradoras = Aseguradora::activas()->orderBy('nombre')->get();
        $ramos = Ramo::activos()->orderBy('nombre')->get();
        $estadosPago = EstadoPago::activos()->orderBy('nombre')->get();

        return view('polizas.index', compact('polizas', 'clientes', 'aseguradoras', 'ramos', 'estadosPago'));
    }

    /**
     * Mostrar formulario para crear nueva póliza
     */
    public function create(Request $request): View
    {
        $clienteId = $request->get('cliente_id');
        
        $clientes = Cliente::orderBy('nombre_razon_social')->get();
        $aseguradoras = Aseguradora::activas()->orderBy('nombre')->get();
        $ramos = Ramo::activos()->orderBy('nombre')->get();
        $estadosPago = EstadoPago::activos()->orderBy('nombre')->get();

        return view('polizas.create', compact('clientes', 'aseguradoras', 'ramos', 'estadosPago', 'clienteId'));
    }

    /**
     * Almacenar nueva póliza
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'aseguradora_id' => 'required|exists:aseguradoras,id',
            'ramo_id' => 'required|exists:ramos,id',
            'estado_pago_id' => 'required|exists:estados_pago,id',
            'numero_poliza' => 'required|string|max:100|unique:polizas',
            'fecha_inicio' => 'required|date',
            'fecha_vencimiento' => 'required|date|after:fecha_inicio',
            'prima' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string'
        ]);

        Poliza::create($request->all());

        return redirect()->route('polizas.index')
            ->with('success', 'Póliza creada exitosamente.');
    }

    /**
     * Mostrar detalles de una póliza específica
     */
    public function show(Poliza $poliza): View
    {
        $poliza->load(['cliente', 'aseguradora', 'ramo', 'estadoPago']);
        
        return view('polizas.show', compact('poliza'));
    }

    /**
     * Mostrar formulario para editar póliza
     */
    public function edit(Poliza $poliza): View
    {
        $clientes = Cliente::orderBy('nombre_razon_social')->get();
        $aseguradoras = Aseguradora::activas()->orderBy('nombre')->get();
        $ramos = Ramo::activos()->orderBy('nombre')->get();
        $estadosPago = EstadoPago::activos()->orderBy('nombre')->get();

        return view('polizas.edit', compact('poliza', 'clientes', 'aseguradoras', 'ramos', 'estadosPago'));
    }

    /**
     * Actualizar póliza
     */
    public function update(Request $request, Poliza $poliza): RedirectResponse
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'aseguradora_id' => 'required|exists:aseguradoras,id',
            'ramo_id' => 'required|exists:ramos,id',
            'estado_pago_id' => 'required|exists:estados_pago,id',
            'numero_poliza' => 'required|string|max:100|unique:polizas,numero_poliza,' . $poliza->id,
            'fecha_inicio' => 'required|date',
            'fecha_vencimiento' => 'required|date|after:fecha_inicio',
            'prima' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string'
        ]);

        $poliza->update($request->all());

        return redirect()->route('polizas.show', $poliza)
            ->with('success', 'Póliza actualizada exitosamente.');
    }

    /**
     * Eliminar póliza
     */
    public function destroy(Poliza $poliza): RedirectResponse
    {
        $poliza->delete();

        return redirect()->route('polizas.index')
            ->with('success', 'Póliza eliminada exitosamente.');
    }
}
