{{-- Tabla compacta para los dashboards. Recibe $lista y $conCiudadano (true/false) --}}
@if ($lista->isEmpty())
    <p class="text-muted mb-0">No hay incidentes para mostrar.</p>
@else
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>N.º</th><th>Fecha</th>
                @if ($conCiudadano)<th>Reportado por</th>@endif
                <th>Categoría</th><th>Ubicación</th><th>Estado</th><th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($lista as $i)
                <tr>
                    <td class="text-nowrap">{{ $i->codigo }}</td>
                    <td class="text-nowrap">{{ $i->Fecha_Incidente }}</td>
                    @if ($conCiudadano)<td>{{ optional($i->usuario)->Nombre_Completo }}</td>@endif
                    <td>{{ $i->Categoria }}</td>
                    <td>{{ $i->Ubicacion }}</td>
                    <td><span class="badge bg-{{ $i->color_estado }}">{{ $i->Estado }}</span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="{{ route('incidentes.show', $i) }}">Ver</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
