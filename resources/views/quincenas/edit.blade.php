@extends('layouts.app')

@section('title', 'Editar Quincena - Control Financiero')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Editar Quincena del {{ $quincena->fecha->format('d/m/Y') }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('quincenas.update', $quincena) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha de la Quincena</label>
                        <input type="date" class="form-control @error('fecha') is-invalid @enderror" 
                               id="fecha" name="fecha" value="{{ old('fecha', $quincena->fecha->format('Y-m-d')) }}" required>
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
                                   id="sueldo" name="sueldo" value="{{ old('sueldo', $quincena->sueldo) }}" required>
                            @error('sueldo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Importante</h6>
                        <p class="mb-1">Al cambiar el sueldo, se ajustarán automáticamente:</p>
                        <ul class="mb-0">
                            <li>Las distribuciones de esta quincena (50%, 30%, 20%)</li>
                            <li>El saldo restante basado en los gastos ya registrados</li>
                        </ul>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>Gastado Actual</h6>
                                    <h5 class="text-danger">${{ number_format($quincena->gastado, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>Restante Actual</h6>
                                    <h5 class="text-success">${{ number_format($quincena->restante, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>Total Gastos</h6>
                                    <h5 class="text-info">{{ $quincena->gastos->count() }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('quincenas.show', $quincena) }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Actualizar Quincena
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection