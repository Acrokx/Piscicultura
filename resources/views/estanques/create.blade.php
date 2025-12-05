@extends('layouts.app')

@section('title', 'Crear Estanque')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-plus"></i> Crear Estanque</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('estanques.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="area" class="form-label">Área (m²)</label>
                        <input type="number" step="0.01" class="form-control" id="area" name="area" required>
                    </div>
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select class="form-control" id="tipo" name="tipo" required>
                            <option value="tierra">Tierra</option>
                            <option value="cemento">Cemento</option>
                            <option value="geomembrana">Geomembrana</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="capacidad_peces" class="form-label">Capacidad de Peces</label>
                        <input type="number" class="form-control" id="capacidad_peces" name="capacidad_peces" required>
                    </div>
                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Crear Estanque
                    </button>
                    <a href="{{ route('estanques.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection