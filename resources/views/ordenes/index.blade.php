@extends('layouts.app')

@section('title', 'Órdenes de venta')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">Órdenes de venta</h1>
        <a href="{{ route('ordenes.create') }}" class="boton-primario">Nueva orden</a>
    </div>

    <section class="tarjeta mt-6 p-4">
        <form method="GET" action="{{ route('ordenes.index') }}" data-list-form data-region="ordenes-region"
              class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6" role="search" aria-label="Buscar órdenes">
            <div class="sm:col-span-2">
                <label for="q" class="etiqueta">Buscar</label>
                <input id="q" type="search" name="q" value="{{ $filtros['q'] ?? '' }}" maxlength="100"
                       placeholder="Número, cliente o título" class="campo" autocomplete="off">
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
                <label for="modalidad" class="etiqueta">Modalidad</label>
                <select id="modalidad" name="modalidad" class="campo">
                    <option value="">Todas</option>
                    @foreach ($modalidades as $modalidad)
                        <option value="{{ $modalidad->codigo }}" @selected(($filtros['modalidad'] ?? '') === $modalidad->codigo)>{{ $modalidad->nombre }}</option>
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
                {{-- Sin JS el enlace limpia todo; con JS el reset recarga la tabla. --}}
                <a href="{{ route('ordenes.index') }}" class="boton-secundario" data-list-limpiar>Limpiar</a>
            </div>
        </form>
        <p data-list-status aria-live="polite" class="mt-2 min-h-5 text-xs text-stone-500"></p>
    </section>

    @error('q')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror

    <div id="ordenes-region" data-list-region class="mt-4">
        @include('ordenes._tabla')
    </div>
@endsection
