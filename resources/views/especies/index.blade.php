@extends('layouts.app')

@section('title', 'Especies')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-fish"></i> Especies</h2>
    <div>
        <a href="{{ route('reports.especies.pdf') }}" class="btn btn-danger me-2">
            <i class="fas fa-file-pdf"></i> Exportar PDF
        </a>
        <a href="{{ route('reports.especies.excel') }}" class="btn btn-success me-2">
            <i class="fas fa-file-excel"></i> Exportar Excel
        </a>
        <a href="{{ route('especies.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Agregar Especie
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
                    <th>Nombre Científico</th>
                    <th>Tiempo de Cosecha (días)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($especies as $especie)
                <tr>
                    <td>{{ $especie->id }}</td>
                    <td>{{ $especie->nombre }}</td>
                    <td><em>{{ $especie->nombre_cientifico }}</em></td>
                    <td>{{ $especie->tiempo_cosecha }}</td>
                    <td>
                        <a href="{{ route('especies.show', $especie) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('especies.edit', $especie) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('especies.destroy', $especie) }}" class="d-inline">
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