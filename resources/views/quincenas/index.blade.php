@extends('layouts.app')

@section('title', 'Quincenas - Control Financiero')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestión de Quincenas</h1>
    <a href="{{ route('quincenas.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nueva Quincena
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($quincenas->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Sueldo</th>
                        <th>Gastado</th>
                        <th>Restante</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quincenas as $quincena)
                    <tr>
                        <td>{{ $quincena->fecha->format('d/m/Y') }}</td>
                        <td class="text-success">${{ number_format($quincena->sueldo, 2) }}</td>
                        <td class="text-danger">${{ number_format($quincena->gastado, 2) }}</td>
                        <td class="text-primary">${{ number_format($quincena->restante, 2) }}</td>
                        <td>
                            @php
                                $porcentaje = $quincena->sueldo > 0 ? ($quincena->gastado / $quincena->sueldo) * 100 : 0;
                            @endphp
                            @if($porcentaje < 50)
                                <span class="badge bg-success">Saludable</span>
                            @elseif($porcentaje < 80)
                                <span class="badge bg-warning">Alerta</span>
                            @else
                                <span class="badge bg-danger">Crítico</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('quincenas.show', $quincena) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('quincenas.edit', $quincena) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('quincenas.destroy', $quincena) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('¿Estás seguro de eliminar esta quincena?')">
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
            {{ $quincenas->links() }}
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
            <h4>No hay quincenas registradas</h4>
            <p class="text-muted">Comienza creando tu primera quincena para llevar el control de tus finanzas.</p>
            <a href="{{ route('quincenas.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Crear Primera Quincena
            </a>
        </div>
        @endif
    </div>
</div>
@endsection