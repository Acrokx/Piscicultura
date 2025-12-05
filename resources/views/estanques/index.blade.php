@extends('layouts.app')

@section('title', 'Estanques')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-water"></i> Estanques</h2>
    <div>
        <a href="{{ route('reports.estanques.pdf') }}" class="btn btn-danger me-2">
            <i class="fas fa-file-pdf"></i> Exportar PDF
        </a>
        <a href="{{ route('reports.estanques.excel') }}" class="btn btn-success me-2">
            <i class="fas fa-file-excel"></i> Exportar Excel
        </a>
        <a href="{{ route('estanques.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Agregar Estanque
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Área</th>
                    <th>Tipo</th>
                    <th>Capacidad Peces</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($estanques as $estanque)
                <tr>
                    <td>{{ $estanque->id }}</td>
                    <td>{{ $estanque->nombre }}</td>
                    <td>{{ $estanque->area }} m²</td>
                    <td>{{ ucfirst($estanque->tipo) }}</td>
                    <td>{{ $estanque->capacidad_peces }}</td>
                    <td>
                        <a href="{{ route('estanques.show', $estanque) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('estanques.edit', $estanque) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('estanques.destroy', $estanque) }}" class="d-inline">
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