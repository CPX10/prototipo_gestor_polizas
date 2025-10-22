@extends('layouts.app')

@section('title', 'Detalles del Cliente - Gestor de Pólizas')
@section('page-title', 'Detalles del Cliente')

@section('page-actions')
    <div class="btn-group" role="group">
        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>
            Editar
        </a>
        <a href="{{ route('polizas.create', ['cliente_id' => $cliente->id]) }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i>
            Nueva Póliza
        </a>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Volver
        </a>
    </div>
@endsection

@section('content')
<div class="row">
    <!-- Información del Cliente -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-person-circle me-2"></i>
                    Información Personal
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Nombre/Razón Social:</strong>
                    <p class="mb-0">{{ $cliente->nombre_razon_social }}</p>
                </div>
                
                <div class="mb-3">
                    <strong>Documento:</strong>
                    <p class="mb-0">
                        <code>{{ $cliente->dni_ruc }}</code>
                        <span class="badge {{ $cliente->tipo == 'persona' ? 'bg-primary' : 'bg-success' }} ms-2">
                            {{ ucfirst($cliente->tipo) }}
                        </span>
                    </p>
                </div>

                @if($cliente->email)
                    <div class="mb-3">
                        <strong>Email:</strong>
                        <p class="mb-0">
                            <i class="bi bi-envelope me-1"></i>
                            {{ $cliente->email }}
                        </p>
                    </div>
                @endif

                @if($cliente->telefono)
                    <div class="mb-3">
                        <strong>Teléfono:</strong>
                        <p class="mb-0">
                            <i class="bi bi-telephone me-1"></i>
                            {{ $cliente->telefono }}
                        </p>
                    </div>
                @endif

                @if($cliente->direccion)
                    <div class="mb-3">
                        <strong>Dirección:</strong>
                        <p class="mb-0">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ $cliente->direccion }}
                        </p>
                    </div>
                @endif

                <div class="mb-3">
                    <strong>Fecha de Registro:</strong>
                    <p class="mb-0">{{ $cliente->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="col-lg-8 mb-4">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card stat-card success h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-file-earmark-text fs-1 mb-2"></i>
                        <h4>{{ $cliente->total_polizas }}</h4>
                        <p class="mb-0">Total Pólizas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card info h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-currency-dollar fs-1 mb-2"></i>
                        <h4>S/ {{ number_format($totalPrimas, 2) }}</h4>
                        <p class="mb-0">Total Primas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card {{ $polizasVencidas > 0 ? 'danger' : 'success' }} h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-exclamation-triangle fs-1 mb-2"></i>
                        <h4>{{ $polizasVencidas }}</h4>
                        <p class="mb-0">Pólizas Vencidas</p>
                    </div>
                </div>
            </div>
        </div>

        @if($polizasProximasVencer > 0)
            <div class="alert alert-warning">
                <i class="bi bi-clock me-2"></i>
                <strong>{{ $polizasProximasVencer }}</strong> pólizas próximas a vencer (30 días)
            </div>
        @endif
    </div>
</div>

<!-- Pólizas del Cliente -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Pólizas del Cliente ({{ $cliente->polizas->count() }})
                </h6>
                <a href="{{ route('polizas.create', ['cliente_id' => $cliente->id]) }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle me-2"></i>
                    Nueva Póliza
                </a>
            </div>
            <div class="card-body">
                @if($cliente->polizas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Número</th>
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
                                @foreach($cliente->polizas as $poliza)
                                    <tr>
                                        <td>
                                            <strong>{{ $poliza->numero_poliza }}</strong>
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
                                        <td>S/ {{ number_format($poliza->prima, 2) }}</td>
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
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-file-earmark-text fs-1 text-muted"></i>
                        <h5 class="text-muted mt-3">No hay pólizas registradas</h5>
                        <p class="text-muted">Este cliente aún no tiene pólizas asociadas.</p>
                        <a href="{{ route('polizas.create', ['cliente_id' => $cliente->id]) }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>
                            Agregar Primera Póliza
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
