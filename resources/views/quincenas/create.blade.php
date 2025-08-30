@extends('layouts.app')

@section('title', 'Nueva Quincena - Control Financiero')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Crear Nueva Quincena</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('quincenas.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha de la Quincena</label>
                        <input type="date" class="form-control @error('fecha') is-invalid @enderror" 
                               id="fecha" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" required>
                        @error('fecha')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="sueldo" class="form-label">Sueldo de la Quincena</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" min="0" 
                                   class="form-control @error('sueldo') is-invalid @enderror" 
                                   id="sueldo" name="sueldo" value="{{ old('sueldo') }}" required>
                            @error('sueldo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Ingresa el monto total que recibirás en esta quincena</div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Información</h6>
                        <p class="mb-1">Se crearán automáticamente las siguientes distribuciones:</p>
                        <ul class="mb-0">
                            <li><strong>50%</strong> - Para gastos principales</li>
                            <li><strong>30%</strong> - Para gastos secundarios</li>
                            <li><strong>20%</strong> - Para ahorro o gastos menores</li>
                        </ul>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('quincenas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Crear Quincena
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection