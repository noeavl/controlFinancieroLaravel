@extends('layouts.app')

@section('title', 'Distribuciones de la Quincena ' . $quincena->fecha->format('d/m/Y'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Distribuciones de la Quincena {{ $quincena->fecha->format('d/m/Y') }}</h1>
    <a href="{{ route('quincenas.show', $quincena) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver a Quincena
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6>Sueldo Total</h6>
                <h4 class="text-success">${{ number_format($quincena->sueldo, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6>Total Distribuido</h6>
                <h4 class="text-primary">${{ number_format($distribuciones->sum('total'), 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6>Total Gastado</h6>
                <h4 class="text-danger">${{ number_format($distribuciones->sum('gastado'), 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6>Total Restante</h6>
                <h4 class="text-info">${{ number_format($distribuciones->sum('restante'), 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="row">
    @foreach($distribuciones as $distribucion)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $distribucion->distribucion }}</h5>
                <span class="badge bg-primary">
                    @php
                        $porcentaje = $quincena->sueldo > 0 ? ($distribucion->total / $quincena->sueldo) * 100 : 0;
                    @endphp
                    {{ number_format($porcentaje, 1) }}%
                </span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Total Asignado:</span>
                        <strong class="text-success">${{ number_format($distribucion->total, 2) }}</strong>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Gastado:</span>
                        <strong class="text-danger">${{ number_format($distribucion->gastado, 2) }}</strong>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Restante:</span>
                        <strong class="text-{{ $distribucion->restante >= 0 ? 'primary' : 'danger' }}">
                            ${{ number_format($distribucion->restante, 2) }}
                        </strong>
                    </div>
                </div>
                
                @php
                    $porcentajeUsado = $distribucion->total > 0 ? ($distribucion->gastado / $distribucion->total) * 100 : 0;
                @endphp
                
                <div class="progress mb-3" style="height: 20px;">
                    <div class="progress-bar 
                         @if($distribucion->restante < 0) bg-danger
                         @elseif($porcentajeUsado < 50) bg-success
                         @elseif($porcentajeUsado < 80) bg-warning
                         @else bg-danger @endif"
                         role="progressbar" style="width: {{ min($porcentajeUsado, 100) }}%">
                        {{ number_format($porcentajeUsado, 1) }}%
                    </div>
                </div>
                
                <div class="text-center">
                    @if($distribucion->restante < 0)
                        <span class="badge bg-danger mb-2">Excedido por ${{ number_format(abs($distribucion->restante), 2) }}</span>
                    @elseif($porcentajeUsado < 50)
                        <span class="badge bg-success mb-2">Saludable</span>
                    @elseif($porcentajeUsado < 80)
                        <span class="badge bg-warning mb-2">Alerta</span>
                    @else
                        <span class="badge bg-danger mb-2">Crítico</span>
                    @endif
                </div>
            </div>
            <div class="card-footer">
                <div class="btn-group w-100" role="group">
                    <a href="{{ route('distribuciones.show', $distribucion) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('distribuciones.edit', $distribucion) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="{{ route('gastos.create') }}?quincena={{ $quincena->id }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-plus"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($distribuciones->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-pie-chart fa-3x text-muted mb-3"></i>
        <h4>No hay distribuciones en esta quincena</h4>
        <p class="text-muted">Las distribuciones se crean automáticamente al registrar una quincena.</p>
    </div>
</div>
@endif

<div class="row mt-4">
    <div class="col-12 text-center">
        <a href="{{ route('gastos.create') }}?quincena={{ $quincena->id }}" class="btn btn-success btn-lg me-3">
            <i class="fas fa-plus me-2"></i>Nuevo Gasto
        </a>
        <a href="{{ route('quincenas.gastos', $quincena) }}" class="btn btn-primary btn-lg">
            <i class="fas fa-list me-2"></i>Ver Gastos de esta Quincena
        </a>
    </div>
</div>
@endsection