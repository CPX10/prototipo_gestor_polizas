@extends('layouts.app')

@section('title', 'Clientes - Gestor de Pólizas')
@section('page-title', 'Gestión de Clientes')

@section('page-actions')
    <a href="{{ route('clientes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Nuevo Cliente
    </a>
@endsection

@section('content')
<!-- Filtros -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-funnel me-2"></i>
            Filtros de Búsqueda
        </h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('clientes.index') }}">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="tipo" class="form-label">Tipo de Cliente</label>
                    <select name="tipo" id="tipo" class="form-select">
                        <option value="">Todos</option>
                        <option value="persona" {{ request('tipo') == 'persona' ? 'selected' : '' }}>Persona</option>
                        <option value="empresa" {{ request('tipo') == 'empresa' ? 'selected' : '' }}>Empresa</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="buscar" class="form-label">Buscar por Nombre o DNI/RUC</label>
                    <input type="text" name="buscar" id="buscar" class="form-control" 
                           value="{{ request('buscar') }}" 
                           placeholder="Ingrese nombre o documento...">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-2"></i>
                            Buscar
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Clientes -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-people me-2"></i>
            Lista de Clientes ({{ $clientes->total() }} registros)
        </h6>
    </div>
    <div class="card-body">
        @if($clientes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Documento</th>
                            <th>Tipo</th>
                            <th>Contacto</th>
                            <th>Pólizas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clientes as $cliente)
                            <tr>
                                <td>
                                    <div>
                                        <strong>{{ $cliente->nombre_razon_social }}</strong>
                                        @if($cliente->direccion)
                                            <br>
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt me-1"></i>
                                                {{ Str::limit($cliente->direccion, 50) }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <code>{{ $cliente->dni_ruc }}</code>
                                </td>
                                <td>
                                    <span class="badge {{ $cliente->tipo == 'persona' ? 'bg-primary' : 'bg-success' }}">
                                        {{ ucfirst($cliente->tipo) }}
                                    </span>
                                </td>
                                <td>
                                    @if($cliente->email)
                                        <div>
                                            <i class="bi bi-envelope me-1"></i>
                                            <small>{{ $cliente->email }}</small>
                                        </div>
                                    @endif
                                    @if($cliente->telefono)
                                        <div>
                                            <i class="bi bi-telephone me-1"></i>
                                            <small>{{ $cliente->telefono }}</small>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $cliente->polizas_count }}</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('clientes.show', $cliente) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Ver detalles">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('clientes.edit', $cliente) }}" 
                                           class="btn btn-sm btn-outline-warning" 
                                           title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('clientes.destroy', $cliente) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('¿Está seguro de eliminar este cliente?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="d-flex justify-content-center mt-4">
                {{ $clientes->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-people fs-1 text-muted"></i>
                <h5 class="text-muted mt-3">No se encontraron clientes</h5>
                <p class="text-muted">Intente ajustar los filtros de búsqueda o agregue un nuevo cliente.</p>
                <a href="{{ route('clientes.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>
                    Agregar Primer Cliente
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
