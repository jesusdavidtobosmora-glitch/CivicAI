@extends('layouts.app')
@section('titulo', $incidente->codigo)

@section('contenido')
    <div class="row">
        <div class="col-xl-7">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-clipboard me-1"></i> Detalle del incidente</span>
                    <span class="badge bg-{{ $incidente->color_estado }}">{{ $incidente->Estado }}</span>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Fecha</dt><dd class="col-sm-8">{{ $incidente->Fecha_Incidente }}</dd>
                        <dt class="col-sm-4">Categoría</dt><dd class="col-sm-8">{{ $incidente->Categoria }}</dd>
                        <dt class="col-sm-4">Ubicación</dt><dd class="col-sm-8">{{ $incidente->Ubicacion }}</dd>
                        <dt class="col-sm-4">Descripción</dt><dd class="col-sm-8">{{ $incidente->Descripcion }}</dd>
                        @unless (auth()->user()->tieneRol('Ciudadano'))
                            <dt class="col-sm-4">Reportado por</dt>
                            <dd class="col-sm-8">
                                {{ optional($incidente->usuario)->Nombre_Completo }}<br>
                                <small class="text-muted">{{ optional($incidente->usuario)->Correo_Usuario }} · {{ optional($incidente->usuario)->Telefono }}</small>
                            </dd>
                        @endunless
                    </dl>
                </div>
                <div class="card-footer d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('incidentes.index') }}"><i class="fas fa-arrow-left"></i> Volver</a>
                    @can('update', $incidente)
                        <a class="btn btn-primary btn-sm" href="{{ route('incidentes.edit', $incidente) }}"><i class="fas fa-edit"></i> Editar</a>
                    @endcan
                    @can('delete', $incidente)
                        <form method="POST" action="{{ route('incidentes.destroy', $incidente) }}" class="mb-0" onsubmit="return confirm('¿Eliminar este incidente? No se puede deshacer.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit"><i class="fas fa-trash"></i> Eliminar</button>
                        </form>
                    @endcan
                </div>
            </div>

            {{-- Google Maps: ubica la dirección escrita (no necesita clave de API) --}}
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-map-marker-alt me-1"></i> Ubicación en el mapa</div>
                <iframe title="Mapa del incidente" width="100%" height="300" style="border:0; display:block" loading="lazy"
                        src="https://maps.google.com/maps?q={{ urlencode($incidente->Ubicacion . ', Bogotá, Colombia') }}&z=16&output=embed"></iframe>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-comments me-1"></i> Seguimiento</div>
                <ul class="list-group list-group-flush">
                    @forelse ($incidente->observaciones as $o)
                        <li class="list-group-item">
                            <div class="small text-muted">{{ optional($o->usuario)->Nombre_Completo }} · {{ $o->Fecha_Validacion }}</div>
                            {{ $o->Observaciones }}
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Aún no hay observaciones.</li>
                    @endforelse
                </ul>

                @can('observar', $incidente)
                    <div class="card-body border-top">
                        <form method="POST" action="{{ route('incidentes.observar', $incidente) }}">
                            @csrf
                            <label class="form-label" for="Observaciones">Tu observación</label>
                            <textarea class="form-control mb-2" id="Observaciones" name="Observaciones" rows="2" maxlength="255" required>{{ old('Observaciones') }}</textarea>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm" name="Estado" aria-label="Nuevo estado">
                                    @foreach (\App\Models\Incidente::ESTADOS as $e)
                                        <option value="{{ $e }}" {{ $incidente->Estado === $e ? 'selected' : '' }}>{{ $e }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-success btn-sm text-nowrap" type="submit">Registrar</button>
                            </div>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </div>
@endsection
