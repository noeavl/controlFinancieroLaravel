@extends('layouts.app')

@section('title', 'Dashboard - Control Financiero')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Dashboard Financiero</h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Quincenas</h6>
                        <h3>{{ $totalQuincenas }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Gastado</h6>
                        <h3>${{ number_format($totalGastado, 2) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-credit-card fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Promedio por Quincena</h6>
                        <h3>${{ number_format($promedioGasto, 2) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Saldo Actual</h6>
                        <h3>${{ $quincenaActual ? number_format($quincenaActual->restante, 2) : '0.00' }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-wallet fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($quincenaActual)
<!-- Quincena Actual -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quincena Actual - {{ $quincenaActual->fecha->format('d/m/Y') }}</h5>
            </div>
            <div class="card-body">
                <div class="row text-center mb-3">
                    <div class="col-6 col-md-4">
                        <h6 class="text-muted mb-1">Sueldo</h6>
                        <h4 class="text-primary mb-0">${{ number_format($quincenaActual->sueldo, 2) }}</h4>
                    </div>
                    <div class="col-6 col-md-4">
                        <h6 class="text-muted mb-1">Gastado</h6>
                        <h4 class="text-danger mb-0">${{ number_format($quincenaActual->gastado, 2) }}</h4>
                    </div>
                    <div class="col-12 col-md-4 mt-2 mt-md-0">
                        <h6 class="text-muted mb-1">Restante</h6>
                        <h4 class="text-success mb-0">${{ number_format($quincenaActual->restante, 2) }}</h4>
                    </div>
                </div>
                
                @php
                    $porcentajeGastado = $quincenaActual->sueldo > 0 ? ($quincenaActual->gastado / $quincenaActual->sueldo) * 100 : 0;
                @endphp
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar progress-bar-striped 
                         @if($porcentajeGastado < 50) bg-success
                         @elseif($porcentajeGastado < 80) bg-warning
                         @else bg-danger @endif"
                         role="progressbar" style="width: {{ min($porcentajeGastado, 100) }}%">
                        <span class="fw-bold">{{ number_format($porcentajeGastado, 1) }}% Gastado</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Distribuciones -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Distribuciones - Quincena Actual</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($quincenaActual->distribuciones as $dist)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0 fw-bold">{{ $dist->distribucion }}</h6>
                                <span class="badge bg-{{ $dist->estado_color }}">{{ $dist->estado }}</span>
                            </div>
                            
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted">Asignado:</small>
                                    <small class="text-primary fw-bold">${{ number_format($dist->total, 2) }}</small>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted">Gastado:</small>
                                    <small class="text-danger fw-bold">${{ number_format($dist->gastado, 2) }}</small>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <small class="fw-bold">Restante:</small>
                                    <small class="fw-bold text-{{ $dist->restante >= 0 ? 'success' : 'danger' }}">
                                        ${{ number_format($dist->restante, 2) }}
                                    </small>
                                </div>
                            </div>
                            
                            @php
                                $porcentajeUsado = $dist->total > 0 ? ($dist->gastado / $dist->total) * 100 : 0;
                            @endphp
                            <div class="progress mb-2" style="height: 10px;">
                                <div class="progress-bar bg-{{ $dist->estado_color }}" 
                                     role="progressbar" 
                                     style="width: {{ min($porcentajeUsado, 100) }}%">
                                </div>
                            </div>
                            <div class="text-center">
                                <small class="text-muted">{{ number_format($porcentajeUsado, 1) }}% usado</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Gastos por Tipo</h5>
            </div>
            <div class="card-body">
                @forelse($gastosPorTipo as $tipo => $total)
                <div class="d-flex justify-content-between mb-3">
                    <span>
                        <i class="fas fa-{{ $tipo == 'Fijo' ? 'lock' : 'random' }} me-2"></i>
                        {{ $tipo }}
                    </span>
                    <span class="badge bg-secondary">${{ number_format($total, 2) }}</span>
                </div>
                @empty
                <p class="text-muted">No hay gastos registrados</p>
                @endforelse
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Gastos por Distribución</h5>
            </div>
            <div class="card-body">
                @forelse($gastosPorDistribucion as $dist => $total)
                <div class="d-flex justify-content-between mb-3">
                    <span>
                        <i class="fas fa-pie-chart me-2"></i>
                        {{ $dist }}
                    </span>
                    <span class="badge bg-secondary">${{ number_format($total, 2) }}</span>
                </div>
                @empty
                <p class="text-muted">No hay gastos registrados</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12 text-center">
        <a href="{{ route('quincenas.create') }}" class="btn btn-primary btn-lg me-3">
            <i class="fas fa-plus me-2"></i>Nueva Quincena
        </a>
        <a href="{{ route('gastos.create') }}" class="btn btn-success btn-lg">
            <i class="fas fa-plus me-2"></i>Registrar Gasto
        </a>
    </div>
</div>
@endsection