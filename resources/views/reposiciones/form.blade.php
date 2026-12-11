@extends('layouts.app')

@php $editando = $entrada->exists; @endphp

@section('title', $editando ? "Editar {$entrada->numeroEntrada}" : 'Nueva entrada')

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('reposiciones') }}" class="hover:underline">Reposición de inventario</a> /</nav>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight">{{ $editando ? "Editar entrada {$entrada->numeroEntrada}" : 'Nueva entrada de inventario' }}</h1>
    <p class="mt-1 text-sm text-stone-600">La entrada se guarda como borrador; las existencias se suman al confirmarla.</p>

    @if ($errors->any())
        <div role="alert" class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ $editando ? route('reposiciones.update', $entrada->reposicionInventarioId) : route('reposiciones.store') }}"
          class="tarjeta mt-6 grid gap-4 p-5 sm:grid-cols-2" novalidate>
        @csrf
        @if ($editando) @method('PUT') @endif

        <div>
            <label for="proveedorId" class="etiqueta">Proveedor <span class="text-red-700">*</span></label>
            <select id="proveedorId" name="proveedorId" required class="campo">
                <option value="">Seleccione…</option>
                @foreach ($proveedores as $proveedor)
                    <option value="{{ $proveedor->proveedorId }}" @selected((string) old('proveedorId', $entrada->proveedorId) === (string) $proveedor->proveedorId)>{{ $proveedor->razonSocial }} ({{ $proveedor->codigo }})</option>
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
        <div class="sm:col-span-2">
            <label for="libroId" class="etiqueta">Libro (físico o híbrido) <span class="text-red-700">*</span></label>
            <select id="libroId" name="libroId" required class="campo">
                <option value="">Seleccione…</option>
                @foreach ($libros as $libro)
                    <option value="{{ $libro->libroId }}" @selected((string) old('libroId', $entrada->libroId) === (string) $libro->libroId)>
                        {{ $libro->titulo }} — {{ $libro->isbn }} — {{ $libro->textoExistencias }}
                    </option>
                @endforeach
            </select>
            @error('libroId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="cantidadRecibida" class="etiqueta">Cantidad recibida <span class="text-red-700">*</span></label>
            <input id="cantidadRecibida" type="number" min="1" max="10000" name="cantidadRecibida" required class="campo"
                   value="{{ old('cantidadRecibida', $entrada->cantidadRecibida) }}">
            @error('cantidadRecibida')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="costoUnitario" class="etiqueta">Costo unitario (L) <span class="text-red-700">*</span></label>
            <input id="costoUnitario" type="number" min="0" step="0.01" name="costoUnitario" required class="campo"
                   value="{{ old('costoUnitario', $entrada->costoUnitario) }}">
            @error('costoUnitario')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="fechaRecepcion" class="etiqueta">Fecha de recepción <span class="text-red-700">*</span></label>
            <input id="fechaRecepcion" type="date" name="fechaRecepcion" required class="campo" max="{{ now()->format('Y-m-d') }}"
                   value="{{ old('fechaRecepcion', $entrada->fechaRecepcion?->format('Y-m-d')) }}">
            @error('fechaRecepcion')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div class="flex flex-wrap items-end gap-2 sm:col-span-2">
            <button type="submit" class="boton-primario">{{ $editando ? 'Guardar cambios' : 'Guardar borrador' }}</button>
            <a href="{{ $editando ? route('reposiciones.show', $entrada->reposicionInventarioId) : \App\Support\Listado::url('reposiciones') }}" class="boton-secundario">Cancelar</a>
        </div>
    </form>
@endsection
