@extends('layouts.app')

@section('title', 'Nuevo Gasto - Control Financiero')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Registrar Nuevo Gasto</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('gastos.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha del Gasto</label>
                        <input type="date" class="form-control @error('fecha') is-invalid @enderror" 
                               id="fecha" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" required>
                        @error('fecha')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="quincena_id" class="form-label">Quincena</label>
                        <select class="form-select @error('quincena_id') is-invalid @enderror" 
                                id="quincena_id" name="quincena_id" required>
                            <option value="">Selecciona una quincena</option>
                            @foreach($quincenas as $quincena)
                            <option value="{{ $quincena->id }}" {{ old('quincena_id', request('quincena')) == $quincena->id ? 'selected' : '' }}>
                                {{ $quincena->fecha->format('d/m/Y') }} - ${{ number_format($quincena->restante, 2) }} disponible
                            </option>
                            @endforeach
                        </select>
                        @error('quincena_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="concepto" class="form-label">Concepto del Gasto</label>
                        <input type="text" class="form-control @error('concepto') is-invalid @enderror" 
                               id="concepto" name="concepto" value="{{ old('concepto') }}" 
                               placeholder="Ej: Supermercado, Gasolina, Restaurante..." required>
                        @error('concepto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="distribucion" class="form-label">Distribución</label>
                                <select class="form-select @error('distribucion') is-invalid @enderror" 
                                        id="distribucion" name="distribucion" required>
                                    <option value="">Selecciona distribución</option>
                                    @foreach($distribuciones as $dist)
                                    <option value="{{ $dist }}" {{ old('distribucion') == $dist ? 'selected' : '' }}>
                                        {{ $dist }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('distribucion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tipo" class="form-label">Tipo de Gasto</label>
                                <select class="form-select @error('tipo') is-invalid @enderror" 
                                        id="tipo" name="tipo" required>
                                    <option value="">Selecciona tipo</option>
                                    @foreach($tipos as $tipo)
                                    <option value="{{ $tipo }}" {{ old('tipo') == $tipo ? 'selected' : '' }}>
                                        <i class="fas fa-{{ $tipo == 'Fijo' ? 'lock' : 'random' }}"></i>
                                        {{ $tipo }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('tipo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <strong>Fijo:</strong> Gastos regulares (renta, servicios)<br>
                                    <strong>Variable:</strong> Gastos ocasionales (entretenimiento, compras)
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="monto" class="form-label">Monto del Gasto</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" min="0" 
                                   class="form-control @error('monto') is-invalid @enderror" 
                                   id="monto" name="monto" value="{{ old('monto') }}" required>
                            @error('monto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Información</h6>
                        <p class="mb-0">
                            Este gasto se descontará automáticamente de la quincena seleccionada 
                            y de la distribución correspondiente.
                        </p>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('gastos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Registrar Gasto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection