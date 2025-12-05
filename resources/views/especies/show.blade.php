@extends('layouts.app')

@section('title', 'Detalles de la Especie')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-fish"></i> Detalles de la Especie</h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>ID:</th>
                        <td>{{ $especie->id }}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>{{ $especie->nombre }}</td>
                    </tr>
                    <tr>
                        <th>Nombre Científico:</th>
                        <td><em>{{ $especie->nombre_cientifico }}</em></td>
                    </tr>
                    <tr>
                        <th>Tiempo de Cosecha:</th>
                        <td>{{ $especie->tiempo_cosecha }} días</td>
                    </tr>
                    <tr>
                        <th>Fecha de Creación:</th>
                        <td>{{ $especie->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
                <a href="{{ route('especies.edit', $especie) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('especies.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>
@endsection