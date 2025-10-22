@extends('layouts.app')

@section('title', 'Nuevo Cliente - Gestor de Pólizas')
@section('page-title', 'Nuevo Cliente')

@section('page-actions')
    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Volver
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-person-plus me-2"></i>
                    Información del Cliente
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('clientes.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tipo" class="form-label">Tipo de Cliente <span class="text-danger">*</span></label>
                            <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                                <option value="">Seleccione el tipo</option>
                                <option value="persona" {{ old('tipo') == 'persona' ? 'selected' : '' }}>Persona Natural</option>
                                <option value="empresa" {{ old('tipo') == 'empresa' ? 'selected' : '' }}>Empresa</option>
                            </select>
                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="nombre_razon_social" class="form-label">
                                <span id="nombre-label">Nombre Completo</span> <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="nombre_razon_social" 
                                   id="nombre_razon_social" 
                                   class="form-control @error('nombre_razon_social') is-invalid @enderror" 
                                   value="{{ old('nombre_razon_social') }}" 
                                   required>
                            @error('nombre_razon_social')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="dni_ruc" class="form-label">
                                <span id="documento-label">DNI</span> <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="dni_ruc" 
                                   id="dni_ruc" 
                                   class="form-control @error('dni_ruc') is-invalid @enderror" 
                                   value="{{ old('dni_ruc') }}" 
                                   required>
                            @error('dni_ruc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Correo Electrónico</label>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" 
                                   name="telefono" 
                                   id="telefono" 
                                   class="form-control @error('telefono') is-invalid @enderror" 
                                   value="{{ old('telefono') }}">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <textarea name="direccion" 
                                  id="direccion" 
                                  class="form-control @error('direccion') is-invalid @enderror" 
                                  rows="3">{{ old('direccion') }}</textarea>
                        @error('direccion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>
                            Guardar Cliente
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
    document.getElementById('tipo').addEventListener('change', function() {
        const tipo = this.value;
        const nombreLabel = document.getElementById('nombre-label');
        const documentoLabel = document.getElementById('documento-label');
        const dniRucInput = document.getElementById('dni_ruc');
        
        if (tipo === 'empresa') {
            nombreLabel.textContent = 'Razón Social';
            documentoLabel.textContent = 'RUC';
            dniRucInput.placeholder = 'Ej: 20123456789';
        } else {
            nombreLabel.textContent = 'Nombre Completo';
            documentoLabel.textContent = 'DNI';
            dniRucInput.placeholder = 'Ej: 12345678';
        }
    });
</script>
@endsection
