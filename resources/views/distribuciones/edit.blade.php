@extends('layouts.app')

@section('title', 'Editar Distribución - Control Financiero')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Editar Distribución {{ $distribucion->distribucion }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('distribuciones.update', $distribucion) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Información</h6>
                        <p class="mb-1">Esta distribución pertenece a la quincena del <strong>{{ $distribucion->quincena->fecha->format('d/m/Y') }}</strong></p>
                        <p class="mb-0">Sueldo total de la quincena: <strong>${{ number_format($distribucion->quincena->sueldo, 2) }}</strong></p>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>Tipo de Distribución</h6>
                                    <span class="badge bg-primary fs-6">{{ $distribucion->distribucion }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>Total Gastado</h6>
                                    <h5 class="text-danger">${{ number_format($distribucion->gastado, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="total" class="form-label">Monto Total Asignado</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" min="0" 
                                   class="form-control @error('total') is-invalid @enderror" 
                                   id="total" name="total" value="{{ old('total', $distribucion->total) }}" required>
                            @error('total')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">
                            Monto original: ${{ number_format($distribucion->total, 2) }}
                        </div>
                    </div>
                    
                    @php
                        $porcentajeActual = $distribucion->quincena->sueldo > 0 ? ($distribucion->total / $distribucion->quincena->sueldo) * 100 : 0;
                    @endphp
                    
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6>Resumen Actual:</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <small><strong>Total Original:</strong><br>${{ number_format($distribucion->total, 2) }}</small>
                                </div>
                                <div class="col-md-4">
                                    <small><strong>Porcentaje Actual:</strong><br>{{ number_format($porcentajeActual, 1) }}% del sueldo</small>
                                </div>
                                <div class="col-md-4">
                                    <small><strong>Restante Actual:</strong><br>
                                        <span class="text-{{ $distribucion->restante >= 0 ? 'success' : 'danger' }}">
                                            ${{ number_format($distribucion->restante, 2) }}
                                        </span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Importante</h6>
                        <p class="mb-0">
                            Al cambiar el monto total, se ajustará automáticamente el saldo restante 
                            basado en los gastos ya registrados en esta distribución 
                            (${{ number_format($distribucion->gastado, 2) }}).
                        </p>
                    </div>
                    
                    @if($distribucion->restante < 0)
                    <div class="alert alert-danger">
                        <h6><i class="fas fa-exclamation-circle me-2"></i>Distribución Excedida</h6>
                        <p class="mb-0">
                            Esta distribución está excedida por ${{ number_format(abs($distribucion->restante), 2) }}. 
                            Considera aumentar el monto total o revisar los gastos registrados.
                        </p>
                    </div>
                    @endif
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('distribuciones.show', $distribucion) }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Actualizar Distribución
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('total').addEventListener('input', function() {
    const nuevoTotal = parseFloat(this.value) || 0;
    const gastado = {{ $distribucion->gastado }};
    const sueldoTotal = {{ $distribucion->quincena->sueldo }};
    
    const nuevoRestante = nuevoTotal - gastado;
    const nuevoPorcentaje = sueldoTotal > 0 ? (nuevoTotal / sueldoTotal) * 100 : 0;
    
    // Podrías agregar aquí lógica para mostrar una vista previa del cambio
    console.log('Nuevo restante:', nuevoRestante);
    console.log('Nuevo porcentaje:', nuevoPorcentaje);
});
</script>
@endpush