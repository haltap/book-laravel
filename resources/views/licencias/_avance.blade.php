{{-- Campos del avance de lectura (pantalla de edición y lector). --}}
<div>
    <label for="paginaActual" class="etiqueta">Página actual <span class="text-red-700">*</span></label>
    <input id="paginaActual" type="number" min="0" max="100000" name="paginaActual" required class="campo"
           value="{{ old('paginaActual', $licencia->paginaActual) }}">
    @error('paginaActual')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
</div>
<div>
    <label for="porcentajeAvance" class="etiqueta">Porcentaje leído <span class="text-red-700">*</span></label>
    <input id="porcentajeAvance" type="number" min="0" max="100" step="0.01" name="porcentajeAvance" required class="campo"
           value="{{ old('porcentajeAvance', (float) $licencia->porcentajeAvance) }}">
    @error('porcentajeAvance')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
</div>
