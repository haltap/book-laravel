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
    <div class="mt-2 flex items-center gap-3">
        <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-bosque-100 text-bosque-700"><x-heroicon-o-clipboard-document-list class="size-6" aria-hidden="true" /></span>
        <div>
            <h1 class="text-2xl font-semibold leading-tight tracking-tight">{{ $editando ? "Editar orden {$orden->numeroOrden}" : 'Nueva orden de venta' }}</h1>
            <p class="text-sm text-stone-600">Elija al cliente, agregue los libros y revise el total antes de guardar. Los campos con <span class="text-red-700" aria-hidden="true">*</span><span class="sr-only">asterisco</span> son obligatorios.</p>
        </div>
    </div>

    @if ($errors->any())
        <x-aviso tipo="error" class="mt-4">
            <p class="font-semibold">Revise los datos de la orden:</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </x-aviso>
    @endif

    <form method="POST" action="{{ $editando ? route('ordenes.update', $orden->ordenVentaId) : route('ordenes.store') }}" class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_20rem]" novalidate>
        @csrf
        @if ($editando) @method('PUT') @endif

        <div class="grid gap-6">
        <section class="tarjeta grid gap-4 p-5 sm:grid-cols-2" aria-labelledby="t-cliente">
            <h2 id="t-cliente" class="flex items-center gap-2 font-semibold sm:col-span-2"><x-heroicon-o-user class="size-5 text-bosque-600" aria-hidden="true" />Cliente y envío</h2>
            <div>
                <label for="clienteId" class="etiqueta">Cliente <span class="text-red-700">*</span></label>
                <select id="clienteId" name="clienteId" required class="campo" data-buscable="Buscar cliente por nombre o código…" @error('clienteId') aria-invalid="true" @enderror>
                    <option value="">Seleccione…</option>
                    @foreach ($clientes as $cliente)
                        <option value="{{ $cliente->clienteId }}" @selected((string) old('clienteId', $orden->clienteId ?? request()->query('cliente')) === (string) $cliente->clienteId)>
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
                <h2 class="flex items-center gap-2 font-semibold"><x-heroicon-o-book-open class="size-5 text-bosque-600" aria-hidden="true" />Libros de la orden</h2>
                <button type="button" class="boton-secundario" data-lineas-agregar><x-heroicon-o-plus class="size-4" aria-hidden="true" />Agregar libro</button>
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

        </div>

        <aside class="tarjeta p-5 text-sm lg:sticky lg:top-24" data-orden-resumen aria-labelledby="t-resumen-orden">
            <h2 id="t-resumen-orden" class="flex items-center gap-2 font-semibold"><x-heroicon-o-calculator class="size-5 text-bosque-600" aria-hidden="true" />Resumen estimado</h2>
            <dl class="mt-3 grid grid-cols-[1fr_auto] gap-y-1 tabular-nums" aria-live="polite">
                <dt class="text-stone-600">Subtotal</dt><dd class="text-right" data-r-subtotal>L 0.00</dd>
                <dt class="text-stone-600">ISV (15 %)</dt><dd class="text-right" data-r-isv>L 0.00</dd>
                <dt class="border-t border-stone-200 pt-2 font-semibold">Total</dt><dd class="border-t border-stone-200 pt-2 text-right text-lg font-semibold text-tierra-oscura" data-r-total>L 0.00</dd>
            </dl>
            <p class="mt-2 text-xs text-stone-600">Estimación con los precios mostrados; el sistema recalcula al guardar.</p>
            <div class="mt-4 grid gap-2">
                <button type="submit" class="boton-primario w-full"><x-heroicon-o-check class="size-4" aria-hidden="true" />{{ $editando ? 'Guardar cambios' : 'Crear orden' }}</button>
                <a href="{{ $editando ? route('ordenes.show', $orden->ordenVentaId) : \App\Support\Listado::url('ordenes') }}" class="boton-secundario w-full">Cancelar</a>
            </div>
        </aside>
    </form>
@endsection
