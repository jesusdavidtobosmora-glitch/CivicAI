@extends('layouts.app')
@section('titulo', 'Reportar incidente')

@section('contenido')
    <div class="card mb-4" style="max-width: 760px">
        <div class="card-body">
            <form method="POST" action="{{ route('incidentes.store') }}">
                @csrf
                @include('incidentes._form')
                <button class="btn btn-primary" type="submit">Guardar reporte</button>
                <a class="btn btn-outline-secondary" href="{{ route('incidentes.index') }}">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
