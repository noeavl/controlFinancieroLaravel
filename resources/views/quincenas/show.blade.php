@extends('layouts.app')

@section('title', 'Quincena del ' . $quincena->fecha->format('d/m/Y'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Quincena del {{ $quincena->fecha->format('d/m/Y') }}</h1>
    <div class="btn-group">
        <a href="{{ route('quincenas.edit', $quincena) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Editar
        </a>
        <a href="{{ route('quincenas.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-primary">Sueldo Total</h5>
                <h2 class="text-primary">${{ number_format($quincena->sueldo, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-danger">Total Gastado</h5>
                <h2 class="text-danger">${{ number_format($quincena->gastado, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success">Restante</h5>
                <h2 class="text-success">${{ number_format($quincena->restante, 2) }}</h2>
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
                    $porcentajeGastado = $quincena->sueldo > 0 ? ($quincena->gastado / $quincena->sueldo) * 100 : 0;
                @endphp
                <div class="progress" style="height: 30px;">
                    <div class="progress-bar progress-bar-striped 
                         @if($porcentajeGastado < 50) bg-success
                         @elseif($porcentajeGastado < 80) bg-warning
                         @else bg-danger @endif"
                         role="progressbar" style="width: {{ min($porcentajeGastado, 100) }}%">
                        {{ number_format($porcentajeGastado, 1) }}% Gastado
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Distribuciones</h5>
                <a href="{{ route('quincenas.distribuciones', $quincena) }}" class="btn btn-sm btn-outline-primary">
                    Ver Todas
                </a>
            </div>
            <div class="card-body">
                @forelse($quincena->distribuciones as $distribucion)
                <div class="d-flex justify-content-between align-items-center mb-3 p-3 border rounded">
                    <div>
                        <h6 class="mb-1">{{ $distribucion->distribucion }}</h6>
                        <small class="text-muted">
                            ${{ number_format($distribucion->gastado, 2) }} de ${{ number_format($distribucion->total, 2) }}
                        </small>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-1 {{ $distribucion->restante >= 0 ? 'text-success' : 'text-danger' }}">
                            ${{ number_format($distribucion->restante, 2) }}
                        </h6>
                        <small class="text-muted">restante</small>
                    </div>
                </div>
                @empty
                <p class="text-muted">No hay distribuciones disponibles</p>
                @endforelse
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Gastos Recientes</h5>
                <a href="{{ route('quincenas.gastos', $quincena) }}" class="btn btn-sm btn-outline-primary">
                    Ver Todos
                </a>
            </div>
            <div class="card-body">
                @forelse($quincena->gastos->take(5) as $gasto)
                <div class="d-flex justify-content-between align-items-center mb-3 p-2 border-start border-3 border-{{ $gasto->tipo == 'Fijo' ? 'warning' : 'info' }}">
                    <div>
                        <h6 class="mb-1">{{ $gasto->concepto }}</h6>
                        <small class="text-muted">
                            {{ $gasto->fecha->format('d/m/Y') }} - {{ $gasto->distribucion }}
                        </small>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-1 text-danger">${{ number_format($gasto->monto, 2) }}</h6>
                        <span class="badge bg-{{ $gasto->tipo == 'Fijo' ? 'warning' : 'info' }}">
                            {{ $gasto->tipo }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-muted">No hay gastos registrados en esta quincena</p>
                @endforelse
                
                @if($quincena->gastos->count() == 0)
                <div class="text-center">
                    <a href="{{ route('gastos.create') }}?quincena={{ $quincena->id }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Registrar Primer Gasto
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 text-center">
        <a href="{{ route('gastos.create') }}?quincena={{ $quincena->id }}" class="btn btn-success btn-lg me-3">
            <i class="fas fa-plus me-2"></i>Nuevo Gasto
        </a>
        <a href="{{ route('quincenas.gastos', $quincena) }}" class="btn btn-primary btn-lg">
            <i class="fas fa-list me-2"></i>Ver Todos los Gastos
        </a>
    </div>
</div>
@endsection