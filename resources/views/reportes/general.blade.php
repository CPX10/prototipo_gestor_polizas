@extends('layouts.app')

@section('title', 'Reporte General - Gestor de Pólizas')
@section('page-title', 'Reporte General de Cartera')

@section('page-actions')
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-danger" onclick="exportarPDF()">
            <i class="bi bi-file-earmark-pdf me-2"></i>
            Exportar PDF
        </button>
        <button type="button" class="btn btn-success" onclick="exportarExcel()">
            <i class="bi bi-file-earmark-excel me-2"></i>
            Exportar Excel
        </button>
        <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Volver
        </a>
    </div>
@endsection

@section('content')
<!-- Filtros -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-funnel me-2"></i>
            Filtros del Reporte
        </h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('reportes.general') }}">
            <div class="row">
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
                <div class="col-md-3 mb-3">
                    <label for="tipo_cliente" class="form-label">Tipo de Cliente</label>
                    <select name="tipo_cliente" id="tipo_cliente" class="form-select">
                        <option value="">Todos</option>
                        <option value="persona" {{ request('tipo_cliente') == 'persona' ? 'selected' : '' }}>Persona</option>
                        <option value="empresa" {{ request('tipo_cliente') == 'empresa' ? 'selected' : '' }}>Empresa</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-2"></i>
                            Aplicar Filtros
                        </button>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <a href="{{ route('reportes.general') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-2"></i>
                            Limpiar Filtros
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Estadísticas del Reporte -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card success h-100">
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
        <div class="card stat-card danger h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Pólizas Vencidas</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($polizasVencidas) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-exclamation-triangle fs-2"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Próximas a Vencer</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($polizasProximasVencer) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-clock fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Pólizas -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-table me-2"></i>
            Detalle de Pólizas ({{ $polizas->count() }} registros)
        </h6>
    </div>
    <div class="card-body">
        @if($polizas->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover" id="tablaReporte">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Documento</th>
                            <th>Tipo</th>
                            <th>Número Póliza</th>
                            <th>Aseguradora</th>
                            <th>Ramo</th>
                            <th>Inicio</th>
                            <th>Vencimiento</th>
                            <th>Estado</th>
                            <th>Prima</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($polizas as $poliza)
                            <tr>
                                <td>{{ $poliza->cliente->nombre_razon_social }}</td>
                                <td><code>{{ $poliza->cliente->dni_ruc }}</code></td>
                                <td>
                                    <span class="badge {{ $poliza->cliente->tipo == 'persona' ? 'bg-primary' : 'bg-success' }}">
                                        {{ ucfirst($poliza->cliente->tipo) }}
                                    </span>
                                </td>
                                <td><strong>{{ $poliza->numero_poliza }}</strong></td>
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
                                <td><strong>S/ {{ number_format($poliza->prima, 2) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-file-earmark-text fs-1 text-muted"></i>
                <h5 class="text-muted mt-3">No hay datos para mostrar</h5>
                <p class="text-muted">Intente ajustar los filtros o verifique que existan pólizas registradas.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function exportarPDF() {
        // Aquí implementarías la lógica de exportación a PDF
        // Por ahora mostramos un mensaje
        alert('Funcionalidad de exportación a PDF en desarrollo');
    }

    function exportarExcel() {
        // Aquí implementarías la lógica de exportación a Excel
        // Por ahora mostramos un mensaje
        alert('Funcionalidad de exportación a Excel en desarrollo');
    }
</script>
@endsection
