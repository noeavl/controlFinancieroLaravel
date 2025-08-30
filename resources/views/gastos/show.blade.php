@extends('layouts.app')

@section('title', 'Detalle del Gasto - Control Financiero')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Detalle del Gasto</h1>
    <div class="btn-group">
        <a href="{{ route('gastos.edit', $gasto) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Editar
        </a>
        <a href="{{ route('gastos.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Información del Gasto</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Fecha:</strong>
                        <p class="text-muted">{{ $gasto->fecha->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Concepto:</strong>
                        <p class="text-muted">{{ $gasto->concepto }}</p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Monto:</strong>
                        <h4 class="text-danger">${{ number_format($gasto->monto, 2) }}</h4>
                    </div>
                    <div class="col-md-6">
                        <strong>Tipo:</strong>
                        <p>
                            <span class="badge bg-{{ $gasto->tipo == 'Fijo' ? 'warning' : 'info' }} fs-6">
                                <i class="fas fa-{{ $gasto->tipo == 'Fijo' ? 'lock' : 'random' }} me-2"></i>
                                {{ $gasto->tipo }}
                            </span>
                        </p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Distribución:</strong>
                        <p>
                            <span class="badge bg-secondary fs-6">{{ $gasto->distribucion }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <strong>Fecha de Registro:</strong>
                        <p class="text-muted">{{ $gasto->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                
                @if($gasto->updated_at != $gasto->created_at)
                <div class="row">
                    <div class="col-12">
                        <strong>Última Modificación:</strong>
                        <p class="text-muted">{{ $gasto->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Quincena Asociada</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h6>{{ $gasto->quincena->fecha->format('d/m/Y') }}</h6>
                    <a href="{{ route('quincenas.show', $gasto->quincena) }}" class="btn btn-sm btn-outline-primary">
                        Ver Quincena Completa
                    </a>
                </div>
                
                <hr>
                
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <span>Sueldo:</span>
                        <strong class="text-success">${{ number_format($gasto->quincena->sueldo, 2) }}</strong>
                    </div>
                </div>
                
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <span>Total Gastado:</span>
                        <strong class="text-danger">${{ number_format($gasto->quincena->gastado, 2) }}</strong>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Restante:</span>
                        <strong class="text-primary">${{ number_format($gasto->quincena->restante, 2) }}</strong>
                    </div>
                </div>
                
                @php
                    $porcentajeGastado = $gasto->quincena->sueldo > 0 ? ($gasto->quincena->gastado / $gasto->quincena->sueldo) * 100 : 0;
                @endphp
                <div class="progress">
                    <div class="progress-bar 
                         @if($porcentajeGastado < 50) bg-success
                         @elseif($porcentajeGastado < 80) bg-warning
                         @else bg-danger @endif"
                         role="progressbar" style="width: {{ min($porcentajeGastado, 100) }}%">
                        {{ number_format($porcentajeGastado, 1) }}%
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5>Acciones</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('gastos.edit', $gasto) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Editar Gasto
                    </a>
                    
                    <form action="{{ route('gastos.destroy', $gasto) }}" method="POST" 
                          onsubmit="return confirm('¿Estás seguro de eliminar este gasto? Esta acción no se puede deshacer.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash me-2"></i>Eliminar Gasto
                        </button>
                    </form>
                    
                    <a href="{{ route('gastos.create') }}?quincena={{ $gasto->quincena->id }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Nuevo Gasto en esta Quincena
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection