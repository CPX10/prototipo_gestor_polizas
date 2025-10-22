@extends('layouts.app')

@section('title', 'Reportes - Gestor de Pólizas')
@section('page-title', 'Sistema de Reportes')

@section('content')
<div class="row">
    <!-- Reporte General -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-graph-up fs-1 text-primary mb-3"></i>
                <h5 class="card-title">Reporte General de Cartera</h5>
                <p class="card-text">Vista completa de todos los clientes y sus pólizas con filtros avanzados.</p>
                <a href="{{ route('reportes.general') }}" class="btn btn-primary">
                    <i class="bi bi-eye me-2"></i>
                    Generar Reporte
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte por Aseguradora -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-building fs-1 text-success mb-3"></i>
                <h5 class="card-title">Reporte por Aseguradora</h5>
                <p class="card-text">Análisis detallado de pólizas agrupadas por aseguradora.</p>
                <a href="{{ route('reportes.por-aseguradora') }}" class="btn btn-success">
                    <i class="bi bi-building me-2"></i>
                    Generar Reporte
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte de Renovaciones -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-check fs-1 text-warning mb-3"></i>
                <h5 class="card-title">Reporte de Renovaciones</h5>
                <p class="card-text">Pólizas próximas a vencer organizadas por mes y filtros específicos.</p>
                <a href="{{ route('reportes.renovaciones') }}" class="btn btn-warning">
                    <i class="bi bi-calendar-check me-2"></i>
                    Generar Reporte
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte Cantidad por Cliente -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-people fs-1 text-info mb-3"></i>
                <h5 class="card-title">Cantidad por Cliente</h5>
                <p class="card-text">Análisis de cuántas pólizas tiene cada cliente con filtros por ramo.</p>
                <a href="{{ route('reportes.cantidad-por-cliente') }}" class="btn btn-info">
                    <i class="bi bi-people me-2"></i>
                    Generar Reporte
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte de Colectivos -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-building-check fs-1 text-secondary mb-3"></i>
                <h5 class="card-title">Reporte de Colectivos</h5>
                <p class="card-text">Análisis específico de pólizas empresariales y clientes corporativos.</p>
                <a href="{{ route('reportes.colectivos') }}" class="btn btn-secondary">
                    <i class="bi bi-building-check me-2"></i>
                    Generar Reporte
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte de Saldos -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-triangle fs-1 text-danger mb-3"></i>
                <h5 class="card-title">Reporte de Saldos</h5>
                <p class="card-text">Pólizas con pagos pendientes o vencidos que requieren atención.</p>
                <a href="{{ route('reportes.saldos') }}" class="btn btn-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Generar Reporte
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Información sobre Exportación -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-info-circle me-2"></i>
                    Información sobre Exportación
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Exportación a PDF</h6>
                        <p class="text-muted">Todos los reportes pueden ser exportados a PDF para impresión o archivo digital. Los PDFs incluyen gráficos y formato profesional.</p>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="bi bi-file-earmark-excel text-success me-2"></i>Exportación a Excel</h6>
                        <p class="text-muted">Los reportes también pueden exportarse a Excel (.xlsx) para análisis adicionales y manipulación de datos.</p>
                    </div>
                </div>
                <div class="alert alert-info">
                    <i class="bi bi-lightbulb me-2"></i>
                    <strong>Tip:</strong> Los botones de exportación aparecerán en cada reporte individual después de generarlo.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
