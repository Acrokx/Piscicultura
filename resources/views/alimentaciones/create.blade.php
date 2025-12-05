@extends('layouts.app')

@section('title', 'Crear Alimentación')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-plus"></i> Crear Alimentación</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('alimentaciones.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="lote_id" class="form-label">Lote</label>
                        <select class="form-control" id="lote_id" name="lote_id" required>
                            <option value="">Seleccionar Lote</option>
                            @foreach($lotes as $lote)
                                <option value="{{ $lote->id }}">{{ $lote->especie->nombre ?? 'N/A' }} - Lote {{ $lote->id }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" required>
                    </div>
                    <div class="mb-3">
                        <label for="cantidad_alimento" class="form-label">Cantidad de Alimento (kg)</label>
                        <input type="number" step="0.01" class="form-control" id="cantidad_alimento" name="cantidad_alimento" required>
                    </div>
                    <div class="mb-3">
                        <label for="tipo_alimento" class="form-label">Tipo de Alimento</label>
                        <input type="text" class="form-control" id="tipo_alimento" name="tipo_alimento" required>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Crear Alimentación
                    </button>
                    <a href="{{ route('alimentaciones.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection