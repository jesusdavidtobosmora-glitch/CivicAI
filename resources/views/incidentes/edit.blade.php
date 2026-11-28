@extends('layouts.app')
@section('titulo', 'Editar ' . $incidente->codigo)

@section('contenido')
    <div class="card mb-4" style="max-width: 760px">
        <div class="card-body">
            <form method="POST" action="{{ route('incidentes.update', $incidente) }}">
                @csrf
                @method('PUT')
                @include('incidentes._form')
                <button class="btn btn-primary" type="submit">Guardar cambios</button>
                <a class="btn btn-outline-secondary" href="{{ route('incidentes.show', $incidente) }}">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
