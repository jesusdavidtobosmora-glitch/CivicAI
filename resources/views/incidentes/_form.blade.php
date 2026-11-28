{{-- Campos compartidos por "crear" y "editar". Recibe $incidente. --}}
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="Fecha_Incidente">Fecha del incidente</label>
        <input class="form-control" type="date" id="Fecha_Incidente" name="Fecha_Incidente" max="{{ now()->toDateString() }}"
               value="{{ old('Fecha_Incidente', $incidente->Fecha_Incidente) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="Categoria">Categoría</label>
        <select class="form-select" id="Categoria" name="Categoria" required>
            <option value="">Selecciona…</option>
            @foreach (\App\Models\Incidente::CATEGORIAS as $c)
                <option value="{{ $c }}" {{ old('Categoria', $incidente->Categoria) === $c ? 'selected' : '' }}>{{ $c }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="Ubicacion">Ubicación</label>
    <input class="form-control" id="Ubicacion" name="Ubicacion" maxlength="255" placeholder="Ej.: Carrera 51 # 47-10, Tunjuelito"
           value="{{ old('Ubicacion', $incidente->Ubicacion) }}" required>
    <div class="form-text">Escribe la dirección lo más exacta posible: con ella se ubica el punto en el mapa.</div>
</div>
<div class="mb-3">
    <label class="form-label" for="Descripcion">Descripción</label>
    <textarea class="form-control" id="Descripcion" name="Descripcion" rows="3" maxlength="255" required>{{ old('Descripcion', $incidente->Descripcion) }}</textarea>
</div>
@if (auth()->user()->esGestion())
    <div class="mb-3">
        <label class="form-label" for="Estado">Estado</label>
        <select class="form-select" id="Estado" name="Estado">
            @foreach (\App\Models\Incidente::ESTADOS as $e)
                <option value="{{ $e }}" {{ old('Estado', $incidente->Estado) === $e ? 'selected' : '' }}>{{ $e }}</option>
            @endforeach
        </select>
    </div>
@endif
