@extends('layouts.app')

@section('title', 'Gastos - Control Financiero')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestión de Gastos</h1>
    <a href="{{ route('gastos.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nuevo Gasto
    </a>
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
                        <th>Quincena</th>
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
                            <a href="{{ route('quincenas.show', $gasto->quincena) }}" class="text-decoration-none">
                                {{ $gasto->quincena->fecha->format('d/m/Y') }}
                            </a>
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
        
        <div class="d-flex justify-content-center">
            {{ $gastos->links() }}
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
            <h4>No hay gastos registrados</h4>
            <p class="text-muted">Comienza registrando tus gastos para llevar un mejor control de tus finanzas.</p>
            <a href="{{ route('gastos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Registrar Primer Gasto
            </a>
        </div>
        @endif
    </div>
</div>

@if($gastos->count() > 0)
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h6>Total de Gastos</h6>
                <h4 class="text-primary">{{ $gastos->total() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h6>Suma Total</h6>
                <h4 class="text-danger">${{ number_format($gastos->sum('monto'), 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h6>Promedio por Gasto</h6>
                <h4 class="text-info">${{ $gastos->count() > 0 ? number_format($gastos->sum('monto') / $gastos->count(), 2) : '0.00' }}</h4>
            </div>
        </div>
    </div>
</div>
@endif
@endsection