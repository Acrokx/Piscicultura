@extends('layouts.app')

@section('title', 'Detalles del Estanque')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-water"></i> Detalles del Estanque</h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>ID:</th>
                        <td>{{ $estanque->id }}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>{{ $estanque->nombre }}</td>
                    </tr>
                    <tr>
                        <th>Área:</th>
                        <td>{{ $estanque->area }} m²</td>
                    </tr>
                    <tr>
                        <th>Tipo:</th>
                        <td>{{ ucfirst($estanque->tipo) }}</td>
                    </tr>
                    <tr>
                        <th>Capacidad de Peces:</th>
                        <td>{{ $estanque->capacidad_peces }}</td>
                    </tr>
                    <tr>
                        <th>Fecha de Creación:</th>
                        <td>{{ $estanque->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
                <a href="{{ route('estanques.edit', $estanque) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('estanques.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>
@endsection