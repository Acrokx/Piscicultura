@extends('layouts.app')

@section('title', 'Alimentaciones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-utensils"></i> Alimentaciones</h2>
    <div>
        <strong>Total Alimento Consumido: {{ $totalAlimento }} kg</strong>
        <a href="{{ route('alimentaciones.create') }}" class="btn btn-success ms-3">
            <i class="fas fa-plus"></i> Agregar Alimentación
        </a>
    </div>
</div>

<form method="GET" class="mb-4">
    <div class="row">
        <div class="col-md-3">
            <label for="fecha" class="form-label">Filtrar por Fecha</label>
            <input type="date" class="form-control" id="fecha" name="fecha" value="{{ request('fecha') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-primary w-100">Filtrar</button>
        </div>
    </div>
</form>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Lote</th>
                    <th>Fecha</th>
                    <th>Cantidad Alimento</th>
                    <th>Tipo Alimento</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($alimentaciones as $alimentacion)
                <tr>
                    <td>{{ $alimentacion->id }}</td>
                    <td>{{ $alimentacion->lote->especie->nombre ?? 'N/A' }} - Lote {{ $alimentacion->lote->id }}</td>
                    <td>{{ $alimentacion->fecha->format('d/m/Y') }}</td>
                    <td>{{ $alimentacion->cantidad_alimento }} kg</td>
                    <td>{{ $alimentacion->tipo_alimento }}</td>
                    <td>
                        <a href="{{ route('alimentaciones.show', $alimentacion) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('alimentaciones.edit', $alimentacion) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('alimentaciones.destroy', $alimentacion) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection