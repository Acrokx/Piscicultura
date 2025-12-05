@extends('layouts.app')

@section('title', 'Lotes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-boxes"></i> Lotes</h2>
    <div>
        <a href="{{ route('reports.lotes.pdf') }}" class="btn btn-danger me-2">
            <i class="fas fa-file-pdf"></i> Exportar PDF
        </a>
        <a href="{{ route('reports.lotes.excel') }}" class="btn btn-success me-2">
            <i class="fas fa-file-excel"></i> Exportar Excel
        </a>
        <a href="{{ route('lotes.create') }}" class="btn btn-warning">
            <i class="fas fa-plus"></i> Agregar Lote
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
                    <th>Especie</th>
                    <th>Estanque</th>
                    <th>Cantidad</th>
                    <th>Fecha de Ingreso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lotes as $lote)
                <tr>
                    <td>{{ $lote->id }}</td>
                    <td>{{ $lote->especie->nombre ?? 'N/A' }}</td>
                    <td>{{ $lote->estanque->nombre ?? 'N/A' }}</td>
                    <td>{{ $lote->cantidad }}</td>
                    <td>{{ $lote->fecha_ingreso->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('lotes.show', $lote) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('lotes.edit', $lote) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('lotes.destroy', $lote) }}" class="d-inline">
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