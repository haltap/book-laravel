@extends('layouts.app')

@php
    $editando = $orden->exists;
    // Filas a dibujar: lo enviado (si hubo error), el detalle guardado o una fila vacía.
    $lineas = old('detalles', $editando
        ? $orden->detalles->map(fn ($d) => [
            'libroId' => $d->libroId, 'modalidadLibroId' => $d->modalidadLibroId,
            'cantidad' => $d->cantidad, 'precioUnitario' => $d->precioUnitario,
        ])->all()
        : []);
    if ($lineas === []) {
        $lineas = [['libroId' => '', 'modalidadLibroId' => '', 'cantidad' => 1, 'precioUnitario' => '']];
    }
@endphp

@section('title', $editando ? "Editar {$orden->numeroOrden}" : 'Nueva orden')

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('ordenes') }}" class="hover:underline">Órdenes de venta</a> /</nav>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight">{{ $editando ? "Editar orden {$orden->numeroOrden}" : 'Nueva orden de venta' }}</h1>

    @if ($errors->any())
        <div role="alert" class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="font-medium">Revise los datos de la orden:</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $editando ? route('ordenes.update', $orden->ordenVentaId) : route('ordenes.store') }}" class="mt-6 space-y-6" novalidate>
        @csrf
        @if ($editando) @method('PUT') @endif

        <section class="tarjeta grid gap-4 p-5 sm:grid-cols-2">
            <div>
                <label for="clienteId" class="etiqueta">Cliente <span class="text-red-700">*</span></label>
                <select id="clienteId" name="clienteId" required class="campo" @error('clienteId') aria-invalid="true" @enderror>
                    <option value="">Seleccione…</option>
                    @foreach ($clientes as $cliente)
                        <option value="{{ $cliente->clienteId }}" @selected((string) old('clienteId', $orden->clienteId) === (string) $cliente->clienteId)>
                            {{ $cliente->nombreCompleto }} ({{ $cliente->codigo }})
                        </option>
                    @endforeach
                </select>
                @error('clienteId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="direccionEnvio" class="etiqueta">Dirección de envío</label>
                <input id="direccionEnvio" name="direccionEnvio" maxlength="255" class="campo"
                       value="{{ old('direccionEnvio', $orden->direccionEnvio) }}" placeholder="Si se deja vacía se usa la del cliente">
                @error('direccionEnvio')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
        </section>

        <section class="tarjeta p-5" data-lineas>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-semibold">Libros</h2>
                <button type="button" class="boton-secundario" data-lineas-agregar>Agregar libro</button>
            </div>
            <p class="mt-1 text-xs text-stone-500">Los libros digitales se venden con cantidad 1. Si deja el precio vacío se usa el precio de venta del libro.</p>
            @error('detalles')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror

            <div class="mt-4 space-y-3" data-lineas-cuerpo>
                @foreach (array_values($lineas) as $i => $linea)
                    @include('ordenes._linea', ['i' => $i, 'linea' => $linea])
                @endforeach
            </div>

            <template data-lineas-plantilla>
                @include('ordenes._linea', ['i' => '__i__', 'linea' => ['libroId' => '', 'modalidadLibroId' => '', 'cantidad' => 1, 'precioUnitario' => '']])
            </template>
        </section>

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="boton-primario">{{ $editando ? 'Guardar cambios' : 'Crear orden' }}</button>
            <a href="{{ $editando ? route('ordenes.show', $orden->ordenVentaId) : \App\Support\Listado::url('ordenes') }}" class="boton-secundario">Cancelar</a>
        </div>
    </form>
@endsection
