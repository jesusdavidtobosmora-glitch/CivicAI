@extends('layouts.app')
@section('titulo', 'Panel de Desarrollador')

@section('contenido')
    <div class="row">
        @include('partials.kpi', ['titulo' => 'Usuarios', 'valor' => $registros['Usuario'], 'color' => 'primary', 'icono' => 'fa-users'])
        @include('partials.kpi', ['titulo' => 'Incidentes', 'valor' => $registros['Incidente'], 'color' => 'danger', 'icono' => 'fa-clipboard-list'])
        @include('partials.kpi', ['titulo' => 'Laravel', 'valor' => app()->version(), 'color' => 'dark', 'icono' => 'fa-code'])
        @include('partials.kpi', ['titulo' => 'PHP / MySQL', 'valor' => PHP_VERSION . ' / ' . $versionDb, 'color' => 'info', 'icono' => 'fa-database'])
    </div>

    <div class="row">
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-database me-1"></i> Registros por tabla</div>
                <table class="table table-sm mb-0">
                    @foreach ($registros as $tabla => $total)
                        <tr><td><code>{{ $tabla }}</code></td><td class="text-end">{{ $total }}</td></tr>
                    @endforeach
                </table>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-user-tag me-1"></i> Usuarios por rol</div>
                <table class="table table-sm mb-0">
                    @foreach ($porRol as $rol => $total)
                        <tr><td>{{ $rol }}</td><td class="text-end">{{ $total }}</td></tr>
                    @endforeach
                </table>
            </div>
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-code me-1"></i> API disponible</div>
                <div class="card-body small">
                    <code>POST {{ route('api.login') }}</code> · login (JSON)<br>
                    <code>GET {{ route('api.incidentes') }}</code> · <a href="{{ route('api.incidentes') }}" target="_blank" rel="noopener">probar</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-eye me-1"></i> Últimos incidentes (solo lectura)</div>
        <div class="card-body">
            @include('partials.tabla-incidentes', ['lista' => $recientes, 'conCiudadano' => true])
        </div>
    </div>
@endsection
