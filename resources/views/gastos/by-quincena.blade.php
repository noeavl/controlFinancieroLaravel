@extends('layouts.app')

@section('title', 'Gastos de la Quincena ' . $quincena->fecha->format('d/m/Y'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gastos de la Quincena {{ $quincena->fecha->format('d/m/Y') }}</h1>
    <div class="btn-group">
        <a href="{{ route('gastos.create') }}?quincena={{ $quincena->id }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nuevo Gasto
        </a>
        <a href="{{ route('quincenas.show', $quincena) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver a Quincena
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6>Total de Gastos</h6>
                <h4 class="text-primary">{{ $gastos->count() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6>Total Gastado</h6>
                <h4 class="text-danger">${{ number_format($gastos->sum('monto'), 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6>Saldo Restante</h6>
                <h4 class="text-success">${{ number_format($quincena->restante, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6>Promedio por Gasto</h6>
                <h4 class="text-info">${{ $gastos->count() > 0 ? number_format($gastos->sum('monto') / $gastos->count(), 2) : '0.00' }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($gastos->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Concepto</th>
                        <th>Distribución</th>
                        <th>Monto</th>
                        <th>Tipo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gastos as $gasto)
                    <tr>
                        <td>{{ $gasto->fecha->format('d/m/Y') }}</td>
                        <td>
                            <strong>{{ $gasto->concepto }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $gasto->distribucion }}</span>
                        </td>
                        <td class="text-danger fw-bold">${{ number_format($gasto->monto, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $gasto->tipo == 'Fijo' ? 'warning' : 'info' }}">
                                <i class="fas fa-{{ $gasto->tipo == 'Fijo' ? 'lock' : 'random' }} me-1"></i>
                                {{ $gasto->tipo }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('gastos.show', $gasto) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('gastos.edit', $gasto) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('gastos.destroy', $gasto) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('¿Estás seguro de eliminar este gasto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
            <h4>No hay gastos en esta quincena</h4>
            <p class="text-muted">Comienza registrando tu primer gasto para esta quincena.</p>
            <a href="{{ route('gastos.create') }}?quincena={{ $quincena->id }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Registrar Primer Gasto
            </a>
        </div>
        @endif
    </div>
</div>

@if($gastos->count() > 0)
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Gastos por Tipo</h5>
            </div>
            <div class="card-body">
                @php
                    $gastosPorTipo = $gastos->groupBy('tipo');
                @endphp
                @foreach($gastosPorTipo as $tipo => $gastosDelTipo)
                <div class="d-flex justify-content-between mb-3">
                    <span>
                        <i class="fas fa-{{ $tipo == 'Fijo' ? 'lock' : 'random' }} me-2"></i>
                        {{ $tipo }} ({{ $gastosDelTipo->count() }})
                    </span>
                    <span class="badge bg-secondary">${{ number_format($gastosDelTipo->sum('monto'), 2) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Gastos por Distribución</h5>
            </div>
            <div class="card-body">
                @php
                    $gastosPorDist = $gastos->groupBy('distribucion');
                @endphp
                @foreach($gastosPorDist as $dist => $gastosDelaDist)
                <div class="d-flex justify-content-between mb-3">
                    <span>
                        <i class="fas fa-pie-chart me-2"></i>
                        {{ $dist }} ({{ $gastosDelaDist->count() }})
                    </span>
                    <span class="badge bg-secondary">${{ number_format($gastosDelaDist->sum('monto'), 2) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif
@endsection