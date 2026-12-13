@extends('layouts.app')

@php $editando = $entrada->exists; @endphp

@section('title', $editando ? "Editar {$entrada->numeroEntrada}" : 'Nueva entrada')

@section('content')
<div class="catalogo mx-auto max-w-6xl">
    <x-form-cabecera :volver="\App\Support\Listado::url('reposiciones')" rotulo="Reposición de inventario" :titulo="$editando ? 'Editar entrada '.$entrada->numeroEntrada : 'Nueva entrada de inventario'" icono="truck">
        La entrada se guarda como borrador; las existencias se suman al confirmarla.
    </x-form-cabecera>

    @if ($errors->any())
        <x-aviso tipo="error" class="mt-4">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </x-aviso>
    @endif

    <form method="POST" action="{{ $editando ? route('reposiciones.update', $entrada->reposicionInventarioId) : route('reposiciones.store') }}"
          class="mt-5 grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_20rem]" data-calculo novalidate>
        @csrf
        @if ($editando) @method('PUT') @endif

        <div class="grid min-w-0 gap-4">
            <x-form-seccion numero="1" titulo="Proveedor y documento" ayuda="Quién envió los libros y con qué comprobante.">
                <div>
                    <label for="proveedorId" class="etiqueta">Proveedor <span class="text-red-700">*</span></label>
                    <select id="proveedorId" data-buscable="Buscar proveedor…" name="proveedorId" required class="campo">
                        <option value="">Seleccione…</option>
                        @foreach ($proveedores as $proveedor)
                            <option value="{{ $proveedor->proveedorId }}" @selected((string) old('proveedorId', $entrada->proveedorId ?? request()->query('proveedor')) === (string) $proveedor->proveedorId)>{{ $proveedor->razonSocial }} ({{ $proveedor->codigo }})</option>
                        @endforeach
                    </select>
                    @error('proveedorId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                        <div>
                    <label for="numeroDocumentoProveedor" class="etiqueta">Documento del proveedor <span class="text-red-700">*</span></label>
                    <input id="numeroDocumentoProveedor" name="numeroDocumentoProveedor" maxlength="40" required class="campo"
                           value="{{ old('numeroDocumentoProveedor', $entrada->numeroDocumentoProveedor) }}" placeholder="Factura o remisión">
                    @error('numeroDocumentoProveedor')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            </x-form-seccion>
            <x-form-seccion numero="2" titulo="Libro recibido" ayuda="Solo aparecen los libros con edición impresa.">
                <div class="sm:col-span-2">
                    <label for="libroId" class="etiqueta">Libro (físico o híbrido) <span class="text-red-700">*</span></label>
                    <select id="libroId" data-buscable="Buscar libro por título o ISBN…" name="libroId" required class="campo">
                        <option value="">Seleccione…</option>
                        @foreach ($libros as $libro)
                            <option value="{{ $libro->libroId }}" @selected((string) old('libroId', $entrada->libroId) === (string) $libro->libroId)>
                                {{ $libro->titulo }} — {{ $libro->isbn }} — {{ $libro->textoExistencias }}
                            </option>
                        @endforeach
                    </select>
                    @error('libroId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            </x-form-seccion>
            <x-form-seccion numero="3" titulo="Cantidad, costo y fecha" ayuda="El total se calcula solo.">
                <div>
                    <label for="cantidadRecibida" class="etiqueta">Cantidad recibida <span class="text-red-700">*</span></label>
                    <input id="cantidadRecibida" type="number" min="1" max="10000" name="cantidadRecibida" data-factor required class="campo"
                           value="{{ old('cantidadRecibida', $entrada->cantidadRecibida) }}">
                    @error('cantidadRecibida')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                        <div>
                    <label for="costoUnitario" class="etiqueta">Costo unitario (L) <span class="text-red-700">*</span></label>
                    <input id="costoUnitario" type="number" min="0" step="0.01" name="costoUnitario" data-factor required class="campo"
                           value="{{ old('costoUnitario', $entrada->costoUnitario) }}">
                    @error('costoUnitario')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                        <div>
                    <label for="fechaRecepcion" class="etiqueta">Fecha de recepción <span class="text-red-700">*</span></label>
                    <input id="fechaRecepcion" type="date" name="fechaRecepcion" required class="campo" max="{{ now()->format('Y-m-d') }}"
                           value="{{ old('fechaRecepcion', $entrada->fechaRecepcion?->format('Y-m-d')) }}">
                    @error('fechaRecepcion')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            </x-form-seccion>
        </div>

        <aside class="tarjeta p-5 text-sm lg:sticky lg:top-24" aria-labelledby="t-lateral">
            <h2 id="t-lateral" class="flex items-center gap-2 font-semibold"><x-heroicon-o-calculator class="size-5 text-bosque-600" aria-hidden="true" />Resumen</h2>
            <p class="mt-3 text-stone-600">Total de la entrada</p>
            <p class="text-3xl font-bold tabular-nums text-tierra-oscura" data-total-factores aria-live="polite">L 0.00</p>
            <p class="mt-1 text-xs text-stone-600">Cantidad recibida × costo unitario.</p>
            <ol class="mt-4 space-y-2 border-t border-stone-200 pt-3 text-stone-600">
                <li class="flex gap-2"><span class="font-semibold text-bosque-700">1.</span> Se guarda como borrador.</li>
                <li class="flex gap-2"><span class="font-semibold text-bosque-700">2.</span> Al confirmarla se suman las existencias.</li>
                <li class="flex gap-2"><span class="font-semibold text-bosque-700">3.</span> Se avisa a quienes esperaban el libro.</li>
            </ol>
            <div class="mt-4 grid gap-2">
                <button type="submit" class="boton-primario w-full"><x-heroicon-o-check class="size-4" aria-hidden="true" />{{ $editando ? 'Guardar cambios' : 'Guardar borrador' }}</button>
                <a href="{{ $editando ? route('reposiciones.show', $entrada->reposicionInventarioId) : \App\Support\Listado::url('reposiciones') }}" class="boton-secundario w-full">Cancelar</a>
            </div>
        </aside>
    </form>
</div>
@endsection
