@extends('layouts.app')

@section('title', 'Favoritos y lista de espera')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">Favoritos y lista de espera</h1>
        <a href="{{ route('seguimientos.create') }}" class="boton-primario">Nueva solicitud</a>
    </div>

    @if ($masEsperados->isNotEmpty())
        <section class="mt-6" aria-labelledby="mas-esperados">
            <h2 id="mas-esperados" class="text-sm font-semibold text-stone-700">Agotados más esperados</h2>
            <ul class="mt-2 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($masEsperados as $libro)
                    <li class="tarjeta flex items-center justify-between gap-3 p-3">
                        <span class="text-sm font-medium">{{ $libro->titulo }}</span>
                        <span class="shrink-0 rounded-full bg-sky-50 px-2 py-0.5 text-xs font-semibold text-sky-800 ring-1 ring-sky-200">
                            {{ $libro->enEspera }} {{ $libro->enEspera === 1 ? 'cliente' : 'clientes' }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="tarjeta mt-6 p-4">
        <form method="GET" action="{{ route('seguimientos.index') }}" data-list-form data-region="seguimientos-region"
              class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6" role="search" aria-label="Buscar solicitudes">
            <div class="sm:col-span-2">
                <label for="q" class="etiqueta">Buscar</label>
                <input id="q" type="search" name="q" value="{{ $filtros['q'] ?? '' }}" maxlength="100"
                       placeholder="Solicitud, cliente, correo, libro o ISBN" class="campo" autocomplete="off">
            </div>
            <div>
                <label for="tipo" class="etiqueta">Tipo</label>
                <select id="tipo" name="tipo" class="campo">
                    <option value="">Todos</option>
                    @foreach ($tipos as $tipo)
                        <option value="{{ $tipo->codigo }}" @selected(($filtros['tipo'] ?? '') === $tipo->codigo)>{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="estado" class="etiqueta">Aviso</label>
                <select id="estado" name="estado" class="campo">
                    <option value="">Todos</option>
                    @foreach ($estados as $estado)
                        <option value="{{ $estado->codigo }}" @selected(($filtros['estado'] ?? '') === $estado->codigo)>{{ $estado->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="fecha_desde" class="etiqueta">Registrado desde</label>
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
                <a href="{{ route('seguimientos.index') }}" class="boton-secundario" data-list-limpiar>Limpiar</a>
            </div>
        </form>
        <p data-list-status aria-live="polite" class="mt-2 min-h-5 text-xs text-stone-500"></p>
    </section>

    @error('q')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror

    <div id="seguimientos-region" data-list-region class="mt-4">
        @include('seguimientos._tabla')
    </div>
@endsection
