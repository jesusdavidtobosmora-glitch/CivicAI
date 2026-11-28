{{-- VISTA de registro público. Siempre crea usuarios con rol Ciudadano. --}}
@extends('layouts.auth')

@section('titulo', 'Crear cuenta')
@section('ancho', 'col-lg-7')

@section('contenido')
    <form method="POST" action="{{ route('registro.guardar') }}">
        @csrf
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-floating mb-3 mb-md-0">
                    <input class="form-control" id="nombre" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}" required>
                    <label for="nombre">Nombre</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input class="form-control" id="apellidos" name="apellidos" placeholder="Apellidos" value="{{ old('apellidos') }}" required>
                    <label for="apellidos">Apellidos</label>
                </div>
            </div>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control" id="correo" name="correo" type="email" placeholder="nombre@correo.com" value="{{ old('correo', $correo) }}" required>
            <label for="correo">Correo electrónico</label>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-floating mb-3 mb-md-0">
                    <input class="form-control" id="identificacion" name="identificacion" inputmode="numeric" placeholder="Identificación" value="{{ old('identificacion') }}" required>
                    <label for="identificacion">Número de identificación</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input class="form-control" id="telefono" name="telefono" type="tel" placeholder="Teléfono" value="{{ old('telefono') }}" required>
                    <label for="telefono">Teléfono</label>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-floating mb-3 mb-md-0">
                    <input class="form-control" id="clave" name="clave" type="password" placeholder="Contraseña" minlength="8" required>
                    <label for="clave">Contraseña</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input class="form-control" id="clave_confirmation" name="clave_confirmation" type="password" placeholder="Confirmar" minlength="8" required>
                    <label for="clave_confirmation">Confirmar contraseña</label>
                </div>
            </div>
        </div>
        <div class="d-grid mt-4"><button class="btn btn-primary" type="submit">Crear cuenta</button></div>
    </form>
@endsection

@section('pie')
    <a href="{{ route('login') }}">¿Ya tienes una cuenta? Inicia sesión</a>
@endsection
