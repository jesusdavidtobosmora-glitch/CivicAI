@extends('layouts.app')
@section('titulo', 'Usuarios')

@section('contenido')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <form class="d-flex flex-wrap gap-2 mb-0" method="GET" action="{{ route('usuarios.index') }}">
                <input class="form-control form-control-sm" style="width:210px" name="q" placeholder="Buscar nombre o correo" value="{{ $texto }}">
                <select class="form-select form-select-sm" style="width:190px" name="cargo">
                    <option value="">Todos los roles</option>
                    @foreach (\App\Models\Usuario::ROLES as $r)
                        <option value="{{ $r }}" {{ $rol === $r ? 'selected' : '' }}>{{ $r }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-primary" type="submit">Filtrar</button>
            </form>
            <a class="btn btn-sm btn-primary" href="{{ route('usuarios.create') }}"><i class="fas fa-user-plus"></i> Nuevo usuario</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Rol</th><th>Estado</th><th>Reportes</th><th style="width:190px">Acciones</th></tr></thead>
                    <tbody>
                    @foreach ($usuarios as $u)
                        <tr>
                            <td>{{ $u->Nombre_Completo }}</td>
                            <td>{{ $u->Correo_Usuario }}</td>
                            <td>{{ $u->Telefono }}</td>
                            <td>{{ $u->Cargo }}</td>
                            <td><span class="badge bg-{{ $u->Estado === 'Activo' ? 'success' : ($u->Estado === 'Suspendido' ? 'danger' : 'secondary') }}">{{ $u->Estado }}</span></td>
                            <td class="text-center">{{ $u->incidentes_count }}</td>
                            <td class="text-nowrap">
                                <a class="btn btn-sm btn-outline-secondary" title="Editar" href="{{ route('usuarios.edit', $u) }}"><i class="fas fa-edit"></i> Editar</a>
                                @if ((int) $u->ID_Usuario !== (int) auth()->user()->ID_Usuario)
                                    <form class="d-inline" method="POST" action="{{ route('usuarios.destroy', $u) }}" onsubmit="return confirm('¿Eliminar este usuario?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Eliminar" type="submit"><i class="fas fa-trash"></i> Eliminar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
