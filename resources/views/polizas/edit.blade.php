@extends('layouts.app')

@section('title', 'Editar Póliza - Gestor de Pólizas')
@section('page-title', 'Editar Póliza')

@section('page-actions')
    <a href="{{ route('polizas.show', $poliza) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Volver
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-pencil-square me-2"></i>
                    Editar Información de la Póliza
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('polizas.update', $poliza) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cliente_id" class="form-label">Cliente <span class="text-danger">*</span></label>
                            <select name="cliente_id" id="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror" required>
                                <option value="">Seleccione un cliente</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" 
                                            {{ old('cliente_id', $poliza->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                        {{ $cliente->nombre_razon_social }} 
                                        ({{ $cliente->dni_ruc }}) - {{ ucfirst($cliente->tipo) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cliente_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="numero_poliza" class="form-label">Número de Póliza <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="numero_poliza" 
                                   id="numero_poliza" 
                                   class="form-control @error('numero_poliza') is-invalid @enderror" 
                                   value="{{ old('numero_poliza', $poliza->numero_poliza) }}" 
                                   placeholder="Ej: POL-2024-001"
                                   required>
                            @error('numero_poliza')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="aseguradora_id" class="form-label">Aseguradora <span class="text-danger">*</span></label>
                            <select name="aseguradora_id" id="aseguradora_id" class="form-select @error('aseguradora_id') is-invalid @enderror" required>
                                <option value="">Seleccione una aseguradora</option>
                                @foreach($aseguradoras as $aseguradora)
                                    <option value="{{ $aseguradora->id }}" {{ old('aseguradora_id', $poliza->aseguradora_id) == $aseguradora->id ? 'selected' : '' }}>
                                        {{ $aseguradora->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('aseguradora_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="ramo_id" class="form-label">Ramo <span class="text-danger">*</span></label>
                            <select name="ramo_id" id="ramo_id" class="form-select @error('ramo_id') is-invalid @enderror" required>
                                <option value="">Seleccione un ramo</option>
                                @foreach($ramos as $ramo)
                                    <option value="{{ $ramo->id }}" {{ old('ramo_id', $poliza->ramo_id) == $ramo->id ? 'selected' : '' }}>
                                        {{ $ramo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('ramo_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="estado_pago_id" class="form-label">Estado de Pago <span class="text-danger">*</span></label>
                            <select name="estado_pago_id" id="estado_pago_id" class="form-select @error('estado_pago_id') is-invalid @enderror" required>
                                <option value="">Seleccione un estado</option>
                                @foreach($estadosPago as $estado)
                                    <option value="{{ $estado->id }}" {{ old('estado_pago_id', $poliza->estado_pago_id) == $estado->id ? 'selected' : '' }}>
                                        {{ $estado->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('estado_pago_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="fecha_inicio" class="form-label">Fecha de Inicio <span class="text-danger">*</span></label>
                            <input type="date" 
                                   name="fecha_inicio" 
                                   id="fecha_inicio" 
                                   class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                   value="{{ old('fecha_inicio', $poliza->fecha_inicio->format('Y-m-d')) }}" 
                                   required>
                            @error('fecha_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="fecha_vencimiento" class="form-label">Fecha de Vencimiento <span class="text-danger">*</span></label>
                            <input type="date" 
                                   name="fecha_vencimiento" 
                                   id="fecha_vencimiento" 
                                   class="form-control @error('fecha_vencimiento') is-invalid @enderror" 
                                   value="{{ old('fecha_vencimiento', $poliza->fecha_vencimiento->format('Y-m-d')) }}" 
                                   required>
                            @error('fecha_vencimiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="prima" class="form-label">Prima (S/) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   name="prima" 
                                   id="prima" 
                                   class="form-control @error('prima') is-invalid @enderror" 
                                   value="{{ old('prima', $poliza->prima) }}" 
                                   step="0.01" 
                                   min="0"
                                   placeholder="0.00"
                                   required>
                            @error('prima')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea name="observaciones" 
                                  id="observaciones" 
                                  class="form-control @error('observaciones') is-invalid @enderror" 
                                  rows="3"
                                  placeholder="Información adicional sobre la póliza...">{{ old('observaciones', $poliza->observaciones) }}</textarea>
                        @error('observaciones')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('polizas.show', $poliza) }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>
                            Actualizar Póliza
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Validar que la fecha de vencimiento sea posterior a la fecha de inicio
    document.getElementById('fecha_vencimiento').addEventListener('change', function() {
        const fechaInicio = document.getElementById('fecha_inicio').value;
        const fechaVencimiento = this.value;
        
        if (fechaInicio && fechaVencimiento && fechaVencimiento <= fechaInicio) {
            this.setCustomValidity('La fecha de vencimiento debe ser posterior a la fecha de inicio');
        } else {
            this.setCustomValidity('');
        }
    });

    document.getElementById('fecha_inicio').addEventListener('change', function() {
        const fechaInicio = this.value;
        const fechaVencimiento = document.getElementById('fecha_vencimiento').value;
        
        if (fechaInicio && fechaVencimiento && fechaVencimiento <= fechaInicio) {
            document.getElementById('fecha_vencimiento').setCustomValidity('La fecha de vencimiento debe ser posterior a la fecha de inicio');
        } else {
            document.getElementById('fecha_vencimiento').setCustomValidity('');
        }
    });
</script>
@endsection
