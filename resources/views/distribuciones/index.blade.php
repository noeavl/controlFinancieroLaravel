@extends('layouts.app')

@section('title', 'Distribuciones - Control Financiero')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestión de Distribuciones</h1>
    <a href="{{ route('quincenas.index') }}" class="btn btn-primary">
        <i class="fas fa-calendar me-2"></i>Ver Quincenas
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($distribuciones->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Quincena</th>
                        <th>Distribución</th>
                        <th>Total Asignado</th>
                        <th>Gastado</th>
                        <th>Restante</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($distribuciones as $distribucion)
                    <tr>
                        <td>
                            <a href="{{ route('quincenas.show', $distribucion->quincena) }}" class="text-decoration-none">
                                {{ $distribucion->quincena->fecha->format('d/m/Y') }}
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-primary fs-6">{{ $distribucion->distribucion }}</span>
                        </td>
                        <td class="text-success">${{ number_format($distribucion->total, 2) }}</td>
                        <td class="text-danger">${{ number_format($distribucion->gastado, 2) }}</td>
                        <td class="text-{{ $distribucion->restante >= 0 ? 'primary' : 'danger' }}">
                            ${{ number_format($distribucion->restante, 2) }}
                        </td>
                        <td>
                            @php
                                $porcentajeUsado = $distribucion->total > 0 ? ($distribucion->gastado / $distribucion->total) * 100 : 0;
                            @endphp
                            @if($distribucion->restante < 0)
                                <span class="badge bg-danger">Excedido</span>
                            @elseif($porcentajeUsado < 50)
                                <span class="badge bg-success">Saludable</span>
                            @elseif($porcentajeUsado < 80)
                                <span class="badge bg-warning">Alerta</span>
                            @else
                                <span class="badge bg-danger">Crítico</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('distribuciones.show', $distribucion) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('distribuciones.edit', $distribucion) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $distribuciones->links() }}
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-pie-chart fa-3x text-muted mb-3"></i>
            <h4>No hay distribuciones registradas</h4>
            <p class="text-muted">Las distribuciones se crean automáticamente al registrar una quincena.</p>
            <a href="{{ route('quincenas.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Crear Primera Quincena
            </a>
        </div>
        @endif
    </div>
</div>

@if($distribuciones->count() > 0)
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h6>Total Distribuciones</h6>
                <h4 class="text-primary">{{ $distribuciones->total() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h6>Total Asignado</h6>
                <h4 class="text-success">${{ number_format($distribuciones->sum('total'), 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h6>Total Gastado</h6>
                <h4 class="text-danger">${{ number_format($distribuciones->sum('gastado'), 2) }}</h4>
            </div>
        </div>
    </div>
</div>
@endif
@endsection