@extends('layouts.app')

@section('title', 'Crear Lote')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-plus"></i> Crear Lote</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('lotes.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="especie_id" class="form-label">Especie</label>
                        <select class="form-control" id="especie_id" name="especie_id" required>
                            <option value="">Seleccionar Especie</option>
                            @foreach($especies as $especie)
                                <option value="{{ $especie->id }}">{{ $especie->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="estanque_id" class="form-label">Estanque</label>
                        <select class="form-control" id="estanque_id" name="estanque_id" required>
                            <option value="">Seleccionar Estanque</option>
                            @foreach($estanques as $estanque)
                                <option value="{{ $estanque->id }}">{{ $estanque->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad</label>
                        <input type="number" class="form-control" id="cantidad" name="cantidad" required>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_ingreso" class="form-label">Fecha de Ingreso</label>
                        <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" required>
                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Crear Lote
                    </button>
                    <a href="{{ route('lotes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection