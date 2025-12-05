@extends('layouts.app')

@section('title', 'Editar Estanque')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-edit"></i> Editar Estanque</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('estanques.update', $estanque) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $estanque->nombre }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="area" class="form-label">Área (m²)</label>
                        <input type="number" step="0.01" class="form-control" id="area" name="area" value="{{ $estanque->area }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select class="form-control" id="tipo" name="tipo" required>
                            <option value="tierra" {{ $estanque->tipo === 'tierra' ? 'selected' : '' }}>Tierra</option>
                            <option value="cemento" {{ $estanque->tipo === 'cemento' ? 'selected' : '' }}>Cemento</option>
                            <option value="geomembrana" {{ $estanque->tipo === 'geomembrana' ? 'selected' : '' }}>Geomembrana</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="capacidad_peces" class="form-label">Capacidad de Peces</label>
                        <input type="number" class="form-control" id="capacidad_peces" name="capacidad_peces" value="{{ $estanque->capacidad_peces }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                        @if($estanque->photo)
                            <img src="{{ asset('storage/' . $estanque->photo) }}" alt="Foto actual" class="mt-2" style="max-width: 200px;">
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar Estanque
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