<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Poliza;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ClienteController extends Controller
{
    /**
     * Mostrar listado de clientes
     */
    public function index(Request $request): View
    {
        $query = Cliente::withCount('polizas');

        // Filtro por tipo
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        // Búsqueda por nombre o DNI/RUC
        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
        }

        $clientes = $query->orderBy('nombre_razon_social')->paginate(15);

        return view('clientes.index', compact('clientes'));
    }

    /**
     * Mostrar formulario para crear nuevo cliente
     */
    public function create(): View
    {
        return view('clientes.create');
    }

    /**
     * Almacenar nuevo cliente
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre_razon_social' => 'required|string|max:255',
            'dni_ruc' => 'required|string|max:20|unique:clientes',
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string',
            'tipo' => 'required|in:persona,empresa'
        ]);

        Cliente::create($request->all());

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente creado exitosamente.');
    }

    /**
     * Mostrar detalles de un cliente específico
     */
    public function show(Cliente $cliente): View
    {
        $cliente->load(['polizas.aseguradora', 'polizas.ramo', 'polizas.estadoPago']);
        
        // Estadísticas del cliente
        $totalPrimas = $cliente->polizas->sum('prima');
        $polizasVencidas = $cliente->polizas->where('fecha_vencimiento', '<', now())->count();
        $polizasProximasVencer = $cliente->polizas->where('fecha_vencimiento', '>=', now())
            ->where('fecha_vencimiento', '<=', now()->addDays(30))->count();

        return view('clientes.show', compact('cliente', 'totalPrimas', 'polizasVencidas', 'polizasProximasVencer'));
    }

    /**
     * Mostrar formulario para editar cliente
     */
    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Actualizar cliente
     */
    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $request->validate([
            'nombre_razon_social' => 'required|string|max:255',
            'dni_ruc' => 'required|string|max:20|unique:clientes,dni_ruc,' . $cliente->id,
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string',
            'tipo' => 'required|in:persona,empresa'
        ]);

        $cliente->update($request->all());

        return redirect()->route('clientes.show', $cliente)
            ->with('success', 'Cliente actualizado exitosamente.');
    }

    /**
     * Eliminar cliente
     */
    public function destroy(Cliente $cliente): RedirectResponse
    {
        // Verificar si tiene pólizas asociadas
        if ($cliente->polizas()->count() > 0) {
            return redirect()->route('clientes.index')
                ->with('error', 'No se puede eliminar el cliente porque tiene pólizas asociadas.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado exitosamente.');
    }
}
