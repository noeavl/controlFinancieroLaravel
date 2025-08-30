@extends('layouts.app')

@section('title', 'Distribución ' . $distribucion->distribucion . ' - Control Financiero')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Distribución {{ $distribucion->distribucion }}</h1>
    <div class="btn-group">
        <a href="{{ route('distribuciones.edit', $distribucion) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Editar
        </a>
        <a href="{{ route('distribuciones.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success">Total Asignado</h5>
                <h2 class="text-success">${{ number_format($distribucion->total, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-danger">Total Gastado</h5>
                <h2 class="text-danger">${{ number_format($distribucion->gastado, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-{{ $distribucion->restante >= 0 ? 'primary' : 'danger' }}">Restante</h5>
                <h2 class="text-{{ $distribucion->restante >= 0 ? 'primary' : 'danger' }}">${{ number_format($distribucion->restante, 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5>Progreso de Gastos</h5>
                @php
                    $porcentajeUsado = $distribucion->total > 0 ? ($distribucion->gastado / $distribucion->total) * 100 : 0;
                @endphp
                <div class="progress" style="height: 30px;">
                    <div class="progress-bar progress-bar-striped 
                         @if($distribucion->restante < 0) bg-danger
                         @elseif($porcentajeUsado < 50) bg-success
                         @elseif($porcentajeUsado < 80) bg-warning
                         @else bg-danger @endif"
                         role="progressbar" style="width: {{ min($porcentajeUsado, 100) }}%">
                        {{ number_format($porcentajeUsado, 1) }}% Usado
                    </div>
                </div>
                @if($distribucion->restante < 0)
                <div class="alert alert-danger mt-2 mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Esta distribución está excedida por ${{ number_format(abs($distribucion->restante), 2) }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Información de la Distribución</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Quincena:</strong>
                        <p>
                            <a href="{{ route('quincenas.show', $distribucion->quincena) }}" class="text-decoration-none">
                                {{ $distribucion->quincena->fecha->format('d/m/Y') }}
                            </a>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <strong>Tipo de Distribución:</strong>
                        <p>
                            <span class="badge bg-primary fs-6">{{ $distribucion->distribucion }}</span>
                        </p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Sueldo Total de la Quincena:</strong>
                        <p class="text-success">${{ number_format($distribucion->quincena->sueldo, 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Porcentaje Asignado:</strong>
                        <p>
                            @php
                                $porcentajeDistribucion = $distribucion->quincena->sueldo > 0 ? ($distribucion->total / $distribucion->quincena->sueldo) * 100 : 0;
                            @endphp
                            {{ number_format($porcentajeDistribucion, 1) }}% del sueldo total
                        </p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <strong>Fecha de Creación:</strong>
                        <p class="text-muted">{{ $distribucion->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Última Modificación:</strong>
                        <p class="text-muted">{{ $distribucion->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Estado de la Quincena</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Sueldo Total:</span>
                        <strong class="text-success">${{ number_format($distribucion->quincena->sueldo, 2) }}</strong>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Total Gastado:</span>
                        <strong class="text-danger">${{ number_format($distribucion->quincena->gastado, 2) }}</strong>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Restante General:</span>
                        <strong class="text-primary">${{ number_format($distribucion->quincena->restante, 2) }}</strong>
                    </div>
                </div>
                
                @php
                    $porcentajeQuincena = $distribucion->quincena->sueldo > 0 ? ($distribucion->quincena->gastado / $distribucion->quincena->sueldo) * 100 : 0;
                @endphp
                <div class="progress">
                    <div class="progress-bar 
                         @if($porcentajeQuincena < 50) bg-success
                         @elseif($porcentajeQuincena < 80) bg-warning
                         @else bg-danger @endif"
                         role="progressbar" style="width: {{ min($porcentajeQuincena, 100) }}%">
                        {{ number_format($porcentajeQuincena, 1) }}%
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5>Acciones Rápidas</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('distribuciones.edit', $distribucion) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Editar Distribución
                    </a>
                    
                    <a href="{{ route('gastos.create') }}?quincena={{ $distribucion->quincena->id }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Nuevo Gasto en esta Quincena
                    </a>
                    
                    <a href="{{ route('quincenas.gastos', $distribucion->quincena) }}" class="btn btn-info">
                        <i class="fas fa-list me-2"></i>Ver Todos los Gastos
                    </a>
                    
                    <a href="{{ route('quincenas.show', $distribucion->quincena) }}" class="btn btn-primary">
                        <i class="fas fa-calendar me-2"></i>Ver Quincena Completa
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection