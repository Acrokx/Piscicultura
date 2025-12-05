@extends('layouts.app')

@section('title', 'FishPanel - Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tachometer-alt text-primary"></i> FishPanel</h1>
                    <p class="text-muted">Sistema de Gestión de Piscicultura</p>
                </div>
                <div>
                    <small class="text-muted">{{ now()->format('d/m/Y H:i') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Principales -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Estanques</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_estanques'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-water fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Especies</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_especies'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-fish fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Lotes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_lotes'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Sensores</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-thermometer-half fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Métricas Avanzadas -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Alimentación Semanal</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['promedio_alimentacion_semanal'] ?? 0 }} kg</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-utensils fa-2x text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">% Mortalidad</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['porcentaje_mortalidad'] ?? 0 }}%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-skull-crossbones fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">FCR</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['fcr'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-dark"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-light shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">Total Alimentación</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_alimentacion'] ?? 0 }} kg</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-weight fa-2x text-dark"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Información y Accesos Rápidos -->
    <div class="row mb-4">
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle"></i> Información del Sistema</h6>
                </div>
                <div class="card-body">
                    <p>FishPanel es una aplicación completa para la gestión de piscicultura que permite:</p>
                    <ul>
                        <li>Gestión completa de estanques, especies y lotes</li>
                        <li>Registro de alimentación y mortalidad</li>
                        <li>Monitoreo ambiental con sensores IoT</li>
                        <li>Reportes PDF/Excel personalizados</li>
                        <li>Métricas avanzadas como FCR y tasas de mortalidad</li>
                    </ul>
                    <p class="text-muted">Utiliza las métricas para optimizar la producción y reducir costos.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-bolt"></i> Accesos Rápidos</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('estanques.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Nuevo Estanque
                        </a>
                        <a href="{{ route('especies.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Nueva Especie
                        </a>
                        <a href="{{ route('lotes.create') }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-plus"></i> Nuevo Lote
                        </a>
                        <a href="{{ route('alimentaciones.create') }}" class="btn btn-info btn-sm">
                            <i class="fas fa-plus"></i> Registrar Alimentación
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gestión del Sistema -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-cogs"></i> Gestión del Sistema</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <a href="{{ route('estanques.index') }}" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-water fa-2x d-block mb-2"></i>
                                <span>Estanques</span>
                            </a>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <a href="{{ route('especies.index') }}" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-fish fa-2x d-block mb-2"></i>
                                <span>Especies</span>
                            </a>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <a href="{{ route('lotes.index') }}" class="btn btn-warning btn-lg w-100">
                                <i class="fas fa-boxes fa-2x d-block mb-2"></i>
                                <span>Lotes</span>
                            </a>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <a href="{{ route('alimentaciones.index') }}" class="btn btn-info btn-lg w-100">
                                <i class="fas fa-utensils fa-2x d-block mb-2"></i>
                                <span>Alimentación</span>
                            </a>
                        </div>
                    </div>
                    @auth
                        @if(auth()->user()->role === 'admin')
                        <div class="row mt-3">
                            <div class="col-md-12 text-center">
                                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-users"></i> Gestionar Usuarios
                                </a>
                            </div>
                        </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection