@extends('layouts.app')

@section('title', 'Dashboard - Gestor de Pólizas')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Estadísticas principales -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card success h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Clientes</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($totalClientes) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Pólizas</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($totalPolizas) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-file-earmark-text fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card info h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Primas</div>
                        <div class="h5 mb-0 font-weight-bold">S/ {{ number_format($totalPrimas, 2) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-currency-dollar fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card warning h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Aseguradoras</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($totalAseguradoras) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-building fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Alertas importantes -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Alertas Importantes
                </h6>
            </div>
            <div class="card-body">
                @if($polizasVencidas > 0)
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle me-2"></i>
                        <strong>{{ $polizasVencidas }}</strong> pólizas vencidas requieren atención inmediata
                    </div>
                @endif

                @if($polizasProximasVencer > 0)
                    <div class="alert alert-warning">
                        <i class="bi bi-clock me-2"></i>
                        <strong>{{ $polizasProximasVencer }}</strong> pólizas próximas a vencer (30 días)
                    </div>
                @endif

                @if($polizasVencidas == 0 && $polizasProximasVencer == 0)
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        ¡Excelente! No hay pólizas vencidas o próximas a vencer
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Distribución de clientes -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-pie-chart me-2"></i>
                    Distribución de Clientes
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 text-primary">{{ $clientesPersona }}</div>
                            <div class="text-muted">Personas</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 text-success">{{ $clientesEmpresa }}</div>
                            <div class="text-muted">Empresas</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Aseguradoras -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-trophy me-2"></i>
                    Top 5 Aseguradoras
                </h6>
            </div>
            <div class="card-body">
                @if($topAseguradoras->count() > 0)
                    @foreach($topAseguradoras as $aseguradora)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong>{{ $aseguradora->nombre }}</strong>
                            </div>
                            <span class="badge bg-primary">{{ $aseguradora->polizas_count }} pólizas</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No hay datos disponibles</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Top Ramos -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-bar-chart me-2"></i>
                    Top 5 Ramos
                </h6>
            </div>
            <div class="card-body">
                @if($topRamos->count() > 0)
                    @foreach($topRamos as $ramo)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong>{{ $ramo->nombre }}</strong>
                            </div>
                            <span class="badge bg-success">{{ $ramo->polizas_count }} pólizas</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No hay datos disponibles</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Pólizas por Estado de Pago -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-credit-card me-2"></i>
                    Pólizas por Estado de Pago
                </h6>
            </div>
            <div class="card-body">
                @if($polizasPorEstado->count() > 0)
                    @foreach($polizasPorEstado as $estado)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center">
                                <div class="me-2" style="width: 12px; height: 12px; background-color: {{ $estado->color }}; border-radius: 50%;"></div>
                                <span>{{ $estado->nombre }}</span>
                            </div>
                            <span class="badge" style="background-color: {{ $estado->color }};">{{ $estado->polizas_count }}</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No hay datos disponibles</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Clientes con más pólizas -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-star me-2"></i>
                    Clientes con más Pólizas
                </h6>
            </div>
            <div class="card-body">
                @if($clientesTopPolizas->count() > 0)
                    @foreach($clientesTopPolizas as $cliente)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong>{{ $cliente->nombre_razon_social }}</strong>
                                <br>
                                <small class="text-muted">{{ ucfirst($cliente->tipo) }}</small>
                            </div>
                            <span class="badge bg-info">{{ $cliente->polizas_count }} pólizas</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No hay datos disponibles</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Pólizas Recientes -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-clock-history me-2"></i>
                    Pólizas Recientes
                </h6>
                <a href="{{ route('polizas.index') }}" class="btn btn-sm btn-primary">
                    Ver todas
                </a>
            </div>
            <div class="card-body">
                @if($polizasRecientes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Número</th>
                                    <th>Cliente</th>
                                    <th>Aseguradora</th>
                                    <th>Ramo</th>
                                    <th>Vencimiento</th>
                                    <th>Estado</th>
                                    <th>Prima</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($polizasRecientes as $poliza)
                                    <tr>
                                        <td>
                                            <strong>{{ $poliza->numero_poliza }}</strong>
                                        </td>
                                        <td>
                                            {{ $poliza->cliente->nombre_razon_social }}
                                            <br>
                                            <small class="text-muted">{{ ucfirst($poliza->cliente->tipo) }}</small>
                                        </td>
                                        <td>{{ $poliza->aseguradora->nombre }}</td>
                                        <td>{{ $poliza->ramo->nombre }}</td>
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">No hay pólizas registradas</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
