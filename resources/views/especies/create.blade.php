@extends('layouts.app')

@section('title', 'Crear Especie')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-plus"></i> Crear Especie</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('especies.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_cientifico" class="form-label">Nombre Científico</label>
                        <input type="text" class="form-control" id="nombre_cientifico" name="nombre_cientifico" required>
                    </div>
                    <div class="mb-3">
                        <label for="tiempo_cosecha" class="form-label">Tiempo de Cosecha (días)</label>
                        <input type="number" class="form-control" id="tiempo_cosecha" name="tiempo_cosecha" required>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Crear Especie
                    </button>
                    <a href="{{ route('especies.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection