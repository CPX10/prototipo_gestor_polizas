@extends('layouts.app')

@section('title', 'Pólizas - Gestor de Pólizas')
@section('page-title', 'Gestión de Pólizas')

@section('page-actions')
    <a href="{{ route('polizas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Nueva Póliza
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
        <form method="GET" action="{{ route('polizas.index') }}">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="cliente_id" class="form-label">Cliente</label>
                    <select name="cliente_id" id="cliente_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ request('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                {{ $cliente->nombre_razon_social }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="aseguradora_id" class="form-label">Aseguradora</label>
                    <select name="aseguradora_id" id="aseguradora_id" class="form-select">
                        <option value="">Todas</option>
                        @foreach($aseguradoras as $aseguradora)
                            <option value="{{ $aseguradora->id }}" {{ request('aseguradora_id') == $aseguradora->id ? 'selected' : '' }}>
                                {{ $aseguradora->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="ramo_id" class="form-label">Ramo</label>
                    <select name="ramo_id" id="ramo_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach($ramos as $ramo)
                            <option value="{{ $ramo->id }}" {{ request('ramo_id') == $ramo->id ? 'selected' : '' }}>
                                {{ $ramo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="estado_pago_id" class="form-label">Estado de Pago</label>
                    <select name="estado_pago_id" id="estado_pago_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach($estadosPago as $estado)
                            <option value="{{ $estado->id }}" {{ request('estado_pago_id') == $estado->id ? 'selected' : '' }}>
                                {{ $estado->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="estado_vencimiento" class="form-label">Estado de Vencimiento</label>
                    <select name="estado_vencimiento" id="estado_vencimiento" class="form-select">
                        <option value="">Todos</option>
                        <option value="vencidas" {{ request('estado_vencimiento') == 'vencidas' ? 'selected' : '' }}>Vencidas</option>
                        <option value="proximas_vencer" {{ request('estado_vencimiento') == 'proximas_vencer' ? 'selected' : '' }}>Próximas a Vencer</option>
                        <option value="vigentes" {{ request('estado_vencimiento') == 'vigentes' ? 'selected' : '' }}>Vigentes</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="buscar" class="form-label">Buscar por Número de Póliza</label>
                    <input type="text" name="buscar" id="buscar" class="form-control" 
                           value="{{ request('buscar') }}" 
                           placeholder="Ingrese número de póliza...">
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

<!-- Lista de Pólizas -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-file-earmark-text me-2"></i>
            Lista de Pólizas ({{ $polizas->total() }} registros)
        </h6>
    </div>
    <div class="card-body">
        @if($polizas->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Cliente</th>
                            <th>Aseguradora</th>
                            <th>Ramo</th>
                            <th>Inicio</th>
                            <th>Vencimiento</th>
                            <th>Estado</th>
                            <th>Prima</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($polizas as $poliza)
                            <tr>
                                <td>
                                    <strong>{{ $poliza->numero_poliza }}</strong>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $poliza->cliente->nombre_razon_social }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            <code>{{ $poliza->cliente->dni_ruc }}</code>
                                            <span class="badge {{ $poliza->cliente->tipo == 'persona' ? 'bg-primary' : 'bg-success' }} ms-1">
                                                {{ ucfirst($poliza->cliente->tipo) }}
                                            </span>
                                        </small>
                                    </div>
                                </td>
                                <td>{{ $poliza->aseguradora->nombre }}</td>
                                <td>{{ $poliza->ramo->nombre }}</td>
                                <td>{{ $poliza->fecha_inicio->format('d/m/Y') }}</td>
                                <td>
                                    {{ $poliza->fecha_vencimiento->format('d/m/Y') }}
                                    @if($poliza->esta_vencida)
                                        <br><small class="text-danger">Vencida</small>
                                    @elseif($poliza->proxima_vencer)
                                        <br><small class="text-warning">Próxima a vencer</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge" style="background-color: {{ $poliza->estadoPago->color }};">
                                        {{ $poliza->estadoPago->nombre }}
                                    </span>
                                </td>
                                <td>
                                    <strong>S/ {{ number_format($poliza->prima, 2) }}</strong>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('polizas.show', $poliza) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Ver detalles">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('polizas.edit', $poliza) }}" 
                                           class="btn btn-sm btn-outline-warning" 
                                           title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('polizas.destroy', $poliza) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('¿Está seguro de eliminar esta póliza?')">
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
                {{ $polizas->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-file-earmark-text fs-1 text-muted"></i>
                <h5 class="text-muted mt-3">No se encontraron pólizas</h5>
                <p class="text-muted">Intente ajustar los filtros de búsqueda o agregue una nueva póliza.</p>
                <a href="{{ route('polizas.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>
                    Agregar Primera Póliza
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
