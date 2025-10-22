@extends('layouts.app')

@section('title', 'Detalles de la Póliza - Gestor de Pólizas')
@section('page-title', 'Detalles de la Póliza')

@section('page-actions')
    <div class="btn-group" role="group">
        <a href="{{ route('polizas.edit', $poliza) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>
            Editar
        </a>
        <a href="{{ route('polizas.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Volver
        </a>
    </div>
@endsection

@section('content')
<div class="row">
    <!-- Información de la Póliza -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Información de la Póliza
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Número de Póliza:</strong>
                        <p class="mb-0">
                            <code class="fs-5">{{ $poliza->numero_poliza }}</code>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Prima:</strong>
                        <p class="mb-0 fs-5 text-success">
                            <strong>S/ {{ number_format($poliza->prima, 2) }}</strong>
                        </p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Cliente:</strong>
                        <p class="mb-0">
                            <a href="{{ route('clientes.show', $poliza->cliente) }}" class="text-decoration-none">
                                {{ $poliza->cliente->nombre_razon_social }}
                            </a>
                            <br>
                            <small class="text-muted">
                                <code>{{ $poliza->cliente->dni_ruc }}</code>
                                <span class="badge {{ $poliza->cliente->tipo == 'persona' ? 'bg-primary' : 'bg-success' }} ms-1">
                                    {{ ucfirst($poliza->cliente->tipo) }}
                                </span>
                            </small>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Aseguradora:</strong>
                        <p class="mb-0">{{ $poliza->aseguradora->nombre }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Ramo:</strong>
                        <p class="mb-0">{{ $poliza->ramo->nombre }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Estado de Pago:</strong>
                        <p class="mb-0">
                            <span class="badge fs-6" style="background-color: {{ $poliza->estadoPago->color }};">
                                {{ $poliza->estadoPago->nombre }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Fecha de Inicio:</strong>
                        <p class="mb-0">{{ $poliza->fecha_inicio->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Fecha de Vencimiento:</strong>
                        <p class="mb-0">
                            {{ $poliza->fecha_vencimiento->format('d/m/Y') }}
                            @if($poliza->esta_vencida)
                                <br><span class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Vencida</span>
                            @elseif($poliza->proxima_vencer)
                                <br><span class="text-warning"><i class="bi bi-clock me-1"></i>Próxima a vencer</span>
                            @else
                                <br><span class="text-success"><i class="bi bi-check-circle me-1"></i>Vigente</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($poliza->observaciones)
                    <div class="mb-3">
                        <strong>Observaciones:</strong>
                        <p class="mb-0">{{ $poliza->observaciones }}</p>
                    </div>
                @endif

                <div class="mb-3">
                    <strong>Fecha de Registro:</strong>
                    <p class="mb-0">{{ $poliza->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Información del Cliente -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-person-circle me-2"></i>
                    Información del Cliente
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Nombre/Razón Social:</strong>
                    <p class="mb-0">{{ $poliza->cliente->nombre_razon_social }}</p>
                </div>
                
                <div class="mb-3">
                    <strong>Documento:</strong>
                    <p class="mb-0">
                        <code>{{ $poliza->cliente->dni_ruc }}</code>
                        <span class="badge {{ $poliza->cliente->tipo == 'persona' ? 'bg-primary' : 'bg-success' }} ms-2">
                            {{ ucfirst($poliza->cliente->tipo) }}
                        </span>
                    </p>
                </div>

                @if($poliza->cliente->email)
                    <div class="mb-3">
                        <strong>Email:</strong>
                        <p class="mb-0">
                            <i class="bi bi-envelope me-1"></i>
                            {{ $poliza->cliente->email }}
                        </p>
                    </div>
                @endif

                @if($poliza->cliente->telefono)
                    <div class="mb-3">
                        <strong>Teléfono:</strong>
                        <p class="mb-0">
                            <i class="bi bi-telephone me-1"></i>
                            {{ $poliza->cliente->telefono }}
                        </p>
                    </div>
                @endif

                @if($poliza->cliente->direccion)
                    <div class="mb-3">
                        <strong>Dirección:</strong>
                        <p class="mb-0">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ $poliza->cliente->direccion }}
                        </p>
                    </div>
                @endif

                <div class="d-grid">
                    <a href="{{ route('clientes.show', $poliza->cliente) }}" class="btn btn-outline-primary">
                        <i class="bi bi-eye me-2"></i>
                        Ver Perfil Completo
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Otras Pólizas del Cliente -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-collection me-2"></i>
                    Otras Pólizas del Cliente
                </h6>
                <a href="{{ route('polizas.create', ['cliente_id' => $poliza->cliente->id]) }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle me-2"></i>
                    Nueva Póliza
                </a>
            </div>
            <div class="card-body">
                @php
                    $otrasPolizas = $poliza->cliente->polizas()->where('id', '!=', $poliza->id)->with(['aseguradora', 'ramo', 'estadoPago'])->get();
                @endphp
                
                @if($otrasPolizas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Número</th>
                                    <th>Aseguradora</th>
                                    <th>Ramo</th>
                                    <th>Vencimiento</th>
                                    <th>Estado</th>
                                    <th>Prima</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($otrasPolizas as $otraPoliza)
                                    <tr>
                                        <td>
                                            <strong>{{ $otraPoliza->numero_poliza }}</strong>
                                        </td>
                                        <td>{{ $otraPoliza->aseguradora->nombre }}</td>
                                        <td>{{ $otraPoliza->ramo->nombre }}</td>
                                        <td>
                                            {{ $otraPoliza->fecha_vencimiento->format('d/m/Y') }}
                                            @if($otraPoliza->esta_vencida)
                                                <br><small class="text-danger">Vencida</small>
                                            @elseif($otraPoliza->proxima_vencer)
                                                <br><small class="text-warning">Próxima a vencer</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge" style="background-color: {{ $otraPoliza->estadoPago->color }};">
                                                {{ $otraPoliza->estadoPago->nombre }}
                                            </span>
                                        </td>
                                        <td>S/ {{ number_format($otraPoliza->prima, 2) }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('polizas.show', $otraPoliza) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Ver detalles">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('polizas.edit', $otraPoliza) }}" 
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
                        <h5 class="text-muted mt-3">No hay otras pólizas</h5>
                        <p class="text-muted">Este cliente solo tiene esta póliza registrada.</p>
                        <a href="{{ route('polizas.create', ['cliente_id' => $poliza->cliente->id]) }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>
                            Agregar Nueva Póliza
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
