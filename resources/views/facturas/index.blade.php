@extends('layouts.app')

@section('title', 'Facturación')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">Facturación</h1>
        <a href="{{ route('facturas.create') }}" class="boton-primario">Emitir factura</a>
    </div>

    <section class="tarjeta mt-6 p-4">
        <form method="GET" action="{{ route('facturas.index') }}" data-list-form data-region="facturas-region"
              class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6" role="search" aria-label="Buscar facturas">
            <div class="sm:col-span-2">
                <label for="q" class="etiqueta">Buscar</label>
                <input id="q" type="search" name="q" value="{{ $filtros['q'] ?? '' }}" maxlength="100"
                       placeholder="Número, cliente, RTN u orden" class="campo" autocomplete="off">
            </div>
            <div>
                <label for="estado" class="etiqueta">Estado</label>
                <select id="estado" name="estado" class="campo">
                    <option value="">Todos</option>
                    @foreach ($estados as $estado)
                        <option value="{{ $estado->codigo }}" @selected(($filtros['estado'] ?? '') === $estado->codigo)>{{ $estado->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="metodo_pago" class="etiqueta">Método de pago</label>
                <select id="metodo_pago" name="metodo_pago" class="campo">
                    <option value="">Todos</option>
                    @foreach ($metodos as $metodo)
                        <option value="{{ $metodo->codigo }}" @selected(($filtros['metodo_pago'] ?? '') === $metodo->codigo)>{{ $metodo->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="fecha_desde" class="etiqueta">Desde</label>
                <input id="fecha_desde" type="date" name="fecha_desde" value="{{ $filtros['fecha_desde'] ?? '' }}" class="campo">
            </div>
            <div>
                <label for="fecha_hasta" class="etiqueta">Hasta</label>
                <input id="fecha_hasta" type="date" name="fecha_hasta" value="{{ $filtros['fecha_hasta'] ?? '' }}" class="campo">
            </div>
            <div>
                <label for="per_page" class="etiqueta">Por página</label>
                <select id="per_page" name="per_page" class="campo">
                    @foreach ($porPagina as $n)
                        <option value="{{ $n }}" @selected((int) ($filtros['per_page'] ?? 15) === $n)>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-5 lg:justify-end">
                <button type="submit" class="boton-primario">Buscar</button>
                <a href="{{ route('facturas.index') }}" class="boton-secundario" data-list-limpiar>Limpiar</a>
            </div>
        </form>
        <p data-list-status aria-live="polite" class="mt-2 min-h-5 text-xs text-stone-500"></p>
    </section>

    @error('q')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror

    <div id="facturas-region" data-list-region class="mt-4">
        @include('facturas._tabla')
    </div>
@endsection
