@extends('layouts.app')
@section('titulo', auth()->user()->tieneRol('Ciudadano') ? 'Mis incidentes' : 'Incidentes')

@section('contenido')
    @php($yo = auth()->user())
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
            {{-- Filtros: viajan en la URL (?q=...&estado=...&categoria=...) --}}
            <form class="d-flex flex-wrap gap-2 mb-0" method="GET" action="{{ route('incidentes.index') }}">
                <input class="form-control form-control-sm" style="width:210px" name="q" placeholder="Buscar descripción o ubicación" value="{{ $texto }}">
                <select class="form-select form-select-sm" style="width:160px" name="estado">
                    <option value="">Todos los estados</option>
                    @foreach (\App\Models\Incidente::ESTADOS as $e)
                        <option value="{{ $e }}" {{ $estado === $e ? 'selected' : '' }}>{{ $e }}</option>
                    @endforeach
                </select>
                <select class="form-select form-select-sm" style="width:180px" name="categoria">
                    <option value="">Todas las categorías</option>
                    @foreach (\App\Models\Incidente::CATEGORIAS as $c)
                        <option value="{{ $c }}" {{ $categoria === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-primary" type="submit">Filtrar</button>
            </form>
            @can('create', \App\Models\Incidente::class)
                <a class="btn btn-sm btn-primary" href="{{ route('incidentes.create') }}"><i class="fas fa-plus"></i> Nuevo incidente</a>
            @endcan
        </div>
        <div class="card-body">
            @if ($incidentes->isEmpty())
                <p class="text-muted mb-0">No hay incidentes con esos filtros.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>N.º</th><th>Fecha</th>
                            @unless ($yo->tieneRol('Ciudadano'))<th>Reportado por</th>@endunless
                            <th>Categoría</th><th>Ubicación</th><th>Descripción</th><th>Estado</th><th style="width:240px">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($incidentes as $i)
                            <tr>
                                <td class="text-nowrap">{{ $i->codigo }}</td>
                                <td class="text-nowrap">{{ $i->Fecha_Incidente }}</td>
                                @unless ($yo->tieneRol('Ciudadano'))<td>{{ optional($i->usuario)->Nombre_Completo }}</td>@endunless
                                <td>{{ $i->Categoria }}</td>
                                <td>{{ $i->Ubicacion }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($i->Descripcion, 60) }}</td>
                                <td><span class="badge bg-{{ $i->color_estado }}">{{ $i->Estado }}</span></td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-outline-primary" title="Ver" href="{{ route('incidentes.show', $i) }}"><i class="fas fa-eye"></i> Ver</a>
                                    @can('update', $i)
                                        <a class="btn btn-sm btn-outline-secondary" title="Editar" href="{{ route('incidentes.edit', $i) }}"><i class="fas fa-edit"></i> Editar</a>
                                    @endcan
                                    @can('delete', $i)
                                        <form class="d-inline" method="POST" action="{{ route('incidentes.destroy', $i) }}" onsubmit="return confirm('¿Eliminar este incidente? No se puede deshacer.')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Eliminar" type="submit"><i class="fas fa-trash"></i> Eliminar</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
