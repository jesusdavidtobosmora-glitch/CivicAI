@extends('layouts.app')
@section('titulo', 'Editar usuario')

@section('contenido')
    <div class="card mb-4" style="max-width: 820px">
        <div class="card-body">
            <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
                @csrf
                @method('PUT')
                @include('usuarios._form', ['esNuevo' => false])
                <button class="btn btn-primary" type="submit">Guardar cambios</button>
                <a class="btn btn-outline-secondary" href="{{ route('usuarios.index') }}">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
