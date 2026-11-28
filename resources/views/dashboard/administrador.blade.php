@extends('layouts.app')
@section('titulo', 'Panel de Administrador')

@section('contenido')
    <div class="row">
        @include('partials.kpi', ['titulo' => 'Usuarios', 'valor' => $totalUsuarios, 'color' => 'primary', 'icono' => 'fa-users'])
        @include('partials.kpi', ['titulo' => 'Usuarios activos', 'valor' => $activos, 'color' => 'success', 'icono' => 'fa-user-check'])
        @include('partials.kpi', ['titulo' => 'Personal interno', 'valor' => $personal, 'color' => 'dark', 'icono' => 'fa-id-badge'])
        @include('partials.kpi', ['titulo' => 'Incidentes abiertos', 'valor' => $conteo['Total'] - $conteo['Cerrado'], 'color' => 'danger', 'icono' => 'fa-clipboard-list'])
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-users me-1"></i> Últimos usuarios</span>
                    <a class="btn btn-sm btn-primary" href="{{ route('usuarios.create') }}"><i class="fas fa-user-plus"></i> Nuevo usuario</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($ultimosUsuarios as $u)
                            <tr>
                                <td>{{ $u->Nombre_Completo }}</td>
                                <td>{{ $u->Correo_Usuario }}</td>
                                <td>{{ $u->Cargo }}</td>
                                <td>{{ $u->Estado }}</td>
                                <td><a class="btn btn-sm btn-outline-primary" href="{{ route('usuarios.edit', $u) }}">Editar</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-user-tag me-1"></i> Usuarios por rol</div>
                <ul class="list-group list-group-flush">
                    @foreach ($porRol as $rol => $total)
                        <li class="list-group-item d-flex justify-content-between">{{ $rol }} <span class="badge bg-primary">{{ $total }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-clipboard-list me-1"></i> Incidentes por estado</div>
                <ul class="list-group list-group-flush">
                    @foreach (\App\Models\Incidente::ESTADOS as $estado)
                        <li class="list-group-item d-flex justify-content-between">{{ $estado }} <strong>{{ $conteo[$estado] }}</strong></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection
