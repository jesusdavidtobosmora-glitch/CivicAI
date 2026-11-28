{{-- Campos compartidos por "crear" y "editar" usuario. Recibe $usuario y $esNuevo. --}}
@php($esUnoMismo = !$esNuevo && (int) $usuario->ID_Usuario === (int) auth()->user()->ID_Usuario)
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="Nombre_Completo">Nombre completo</label>
        <input class="form-control" id="Nombre_Completo" name="Nombre_Completo" value="{{ old('Nombre_Completo', $usuario->Nombre_Completo) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="Correo_Usuario">Correo</label>
        <input class="form-control" type="email" id="Correo_Usuario" name="Correo_Usuario" value="{{ old('Correo_Usuario', $usuario->Correo_Usuario) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="Numero_Identificacion">Número de identificación</label>
        <input class="form-control" id="Numero_Identificacion" name="Numero_Identificacion" inputmode="numeric" value="{{ old('Numero_Identificacion', $usuario->Numero_Identificacion) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="Telefono">Teléfono</label>
        <input class="form-control" type="tel" id="Telefono" name="Telefono" value="{{ old('Telefono', $usuario->Telefono) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="Cargo">Rol</label>
        @if ($esUnoMismo)
            <input type="hidden" name="Cargo" value="{{ $usuario->Cargo }}">
            <input class="form-control" value="{{ $usuario->Cargo }}" disabled>
            <div class="form-text">No puedes cambiar tu propio rol.</div>
        @else
            <select class="form-select" id="Cargo" name="Cargo">
                @foreach (\App\Models\Usuario::ROLES as $r)
                    <option value="{{ $r }}" {{ old('Cargo', $usuario->Cargo) === $r ? 'selected' : '' }}>{{ $r }}</option>
                @endforeach
            </select>
        @endif
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="Estado">Estado</label>
        @if ($esUnoMismo)
            <input type="hidden" name="Estado" value="Activo">
            <input class="form-control" value="Activo" disabled>
        @else
            <select class="form-select" id="Estado" name="Estado">
                @foreach (\App\Models\Usuario::ESTADOS as $s)
                    <option value="{{ $s }}" {{ old('Estado', $usuario->Estado) === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        @endif
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="Dependencia">Dependencia <small class="text-muted">(personal interno)</small></label>
        <select class="form-select" id="Dependencia" name="Dependencia">
            <option value="">—</option>
            @foreach (\App\Models\Usuario::DEPENDENCIAS as $d)
                <option value="{{ $d }}" {{ old('Dependencia', $usuario->Dependencia) === $d ? 'selected' : '' }}>{{ $d }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="Modalidad">Modalidad <small class="text-muted">(personal interno)</small></label>
        <select class="form-select" id="Modalidad" name="Modalidad">
            <option value="">—</option>
            @foreach (\App\Models\Usuario::MODALIDADES as $m)
                <option value="{{ $m }}" {{ old('Modalidad', $usuario->Modalidad) === $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="clave">Contraseña</label>
        <input class="form-control" type="password" id="clave" name="clave" minlength="8" {{ $esNuevo ? 'required' : '' }}
               placeholder="{{ $esNuevo ? 'Mínimo 8 caracteres' : 'Déjala vacía para no cambiarla' }}">
    </div>
</div>
