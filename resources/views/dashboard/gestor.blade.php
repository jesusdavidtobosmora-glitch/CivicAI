@extends('layouts.app')
@section('titulo', 'Panel de Gestor de Reportes')

@section('contenido')
    <div class="row">
        @include('partials.kpi', ['titulo' => 'Por atender', 'valor' => $conteo['Activo'], 'color' => 'danger', 'icono' => 'fa-inbox'])
        @include('partials.kpi', ['titulo' => 'En progreso', 'valor' => $conteo['En Progreso'], 'color' => 'warning', 'icono' => 'fa-tools'])
        @include('partials.kpi', ['titulo' => 'En pausa', 'valor' => $conteo['Pausa'], 'color' => 'secondary', 'icono' => 'fa-pause-circle'])
        @include('partials.kpi', ['titulo' => 'Cerrados', 'valor' => $conteo['Cerrado'], 'color' => 'success', 'icono' => 'fa-check-circle'])
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-inbox me-1"></i> Incidentes por atender (más antiguos primero)</div>
                <div class="card-body">
                    @include('partials.tabla-incidentes', ['lista' => $pendientes, 'conCiudadano' => true])
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-layer-group me-1"></i> Abiertos por categoría</div>
                <ul class="list-group list-group-flush">
                    @forelse ($porCategoria as $fila)
                        <li class="list-group-item d-flex justify-content-between">{{ $fila->Categoria }} <span class="badge bg-primary">{{ $fila->total }}</span></li>
                    @empty
                        <li class="list-group-item text-muted">Sin incidentes abiertos.</li>
                    @endforelse
                </ul>
            </div>
            <div class="card mb-4"><div class="card-body">Has analizado <strong>{{ $misAnalisis }}</strong> incidente(s).</div></div>
        </div>
    </div>
@endsection
