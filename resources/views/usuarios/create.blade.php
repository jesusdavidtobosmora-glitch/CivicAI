@extends('layouts.app')
@section('titulo', 'Nuevo usuario')

@section('contenido')
    <div class="card mb-4" style="max-width: 820px">
        <div class="card-body">
            <form method="POST" action="{{ route('usuarios.store') }}">
                @csrf
                @include('usuarios._form', ['esNuevo' => true])
                <button class="btn btn-primary" type="submit">Crear usuario</button>
                <a class="btn btn-outline-secondary" href="{{ route('usuarios.index') }}">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
