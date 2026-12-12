{{-- Una fila de detalle. $i es el índice (o "__i__" en la plantilla). --}}
<div data-linea class="grid gap-3 rounded-xl border border-bosque-200 bg-bosque-50/60 p-3 sm:grid-cols-12 sm:items-start">
    <div class="sm:col-span-5">
        <label for="detalles-{{ $i }}-libro" class="etiqueta">Libro</label>
        <select id="detalles-{{ $i }}-libro" name="detalles[{{ $i }}][libroId]" class="campo" data-buscable="Buscar libro por título…">
            <option value="">Seleccione…</option>
            @foreach ($libros as $libro)
                <option value="{{ $libro->libroId }}" data-precio="{{ $libro->precioVenta }}" @selected((string) ($linea['libroId'] ?? '') === (string) $libro->libroId)>
                    {{ $libro->titulo }} — {{ $libro->formato->nombre }}, L {{ number_format($libro->precioVenta, 2) }}— {{ $libro->textoExistencias }}
                </option>
            @endforeach
        </select>
        @error("detalles.$i.libroId")<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <label for="detalles-{{ $i }}-modalidad" class="etiqueta">Modalidad</label>
        <select id="detalles-{{ $i }}-modalidad" name="detalles[{{ $i }}][modalidadLibroId]" class="campo">
            @foreach ($modalidades as $modalidad)
                <option value="{{ $modalidad->modalidadLibroId }}" data-codigo="{{ $modalidad->codigo }}" @selected((string) ($linea['modalidadLibroId'] ?? '') === (string) $modalidad->modalidadLibroId)>{{ $modalidad->nombre }}</option>
            @endforeach
        </select>
        @error("detalles.$i.modalidadLibroId")<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <label for="detalles-{{ $i }}-cantidad" class="etiqueta">Cantidad</label>
        <input id="detalles-{{ $i }}-cantidad" type="number" min="1" max="999" name="detalles[{{ $i }}][cantidad]" value="{{ $linea['cantidad'] ?? 1 }}" class="campo">
        @error("detalles.$i.cantidad")<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <label for="detalles-{{ $i }}-precio" class="etiqueta">Precio (L)</label>
        <input id="detalles-{{ $i }}-precio" type="number" min="0" step="0.01" name="detalles[{{ $i }}][precioUnitario]" value="{{ $linea['precioUnitario'] ?? '' }}" class="campo" placeholder="Del libro">
        @error("detalles.$i.precioUnitario")<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div class="flex items-center justify-between gap-2 sm:col-span-1 sm:flex-col sm:items-end sm:pt-7">
        <p class="text-xs tabular-nums text-stone-600 sm:text-right"><span class="sr-only">Subtotal de la línea: </span><span data-linea-parcial class="font-semibold text-tierra-oscura">—</span></p>
        <button type="button" class="boton-icono size-9 text-red-700 hover:bg-red-50" data-lineas-quitar title="Quitar esta línea" aria-label="Quitar esta línea"><x-heroicon-o-trash class="size-5" aria-hidden="true" /></button>
    </div>
</div>
