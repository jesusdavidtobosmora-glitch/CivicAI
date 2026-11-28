@extends('layouts.app')
@section('titulo', 'Panel de Ciudadano')

@section('contenido')
    <div class="row">
        @include('partials.kpi', ['titulo' => 'Mis reportes', 'valor' => $conteo['Total'], 'color' => 'primary', 'icono' => 'fa-clipboard-list'])
        @include('partials.kpi', ['titulo' => 'Pendientes', 'valor' => $conteo['Activo'], 'color' => 'danger', 'icono' => 'fa-exclamation-circle'])
        @include('partials.kpi', ['titulo' => 'En progreso', 'valor' => $conteo['En Progreso'] + $conteo['Pausa'], 'color' => 'warning', 'icono' => 'fa-tools'])
        @include('partials.kpi', ['titulo' => 'Resueltos', 'valor' => $conteo['Cerrado'], 'color' => 'success', 'icono' => 'fa-check-circle'])
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-list me-1"></i> Mis últimos reportes</span>
            <a class="btn btn-sm btn-primary" href="{{ route('incidentes.create') }}"><i class="fas fa-plus"></i> Reportar incidente</a>
        </div>
        <div class="card-body">
            @include('partials.tabla-incidentes', ['lista' => $recientes, 'conCiudadano' => false])
        </div>
    </div>
@endsection
