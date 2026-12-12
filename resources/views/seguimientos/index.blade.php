@extends('layouts.app')

@section('title', 'Favoritos y lista de espera')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">Favoritos y lista de espera</h1>
        <a href="{{ route('seguimientos.create') }}" class="boton-primario">Nueva solicitud</a>
    </div>

    <section class="mt-6" aria-labelledby="panel-demanda">
        <h2 id="panel-demanda" class="sr-only">Demanda de los clientes</h2>
        <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([
                ['Clientes esperando', $indicadores['esperando'], 'bell-alert', 'Solicitudes de lista de espera pendientes'],
                ['Agotados esperados', $indicadores['agotadosEsperados'], 'archive-box-x-mark', 'Libros físicos sin existencias con clientes esperando'],
                ['Sin reposición', $indicadores['sinReposicion'], 'truck', 'De esos, los que aún no tienen entrada en borrador'],
                ['Favoritos guardados', $indicadores['favoritos'], 'heart', 'Interés acumulado en el catálogo'],
            ] as [$titulo, $valor, $icono, $ayuda])
                <div class="tarjeta border-l-4 border-l-bosque-300 p-4" title="{{ $ayuda }}">
                    <dt class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-stone-600"><x-dynamic-component :component="'heroicon-o-'.$icono" class="size-4 text-bosque-600" aria-hidden="true" />{{ $titulo }}</dt>
                    <dd class="mt-1 text-2xl font-semibold tabular-nums text-tinta">{{ $valor }}</dd>
                    <p class="mt-0.5 text-xs text-stone-600">{{ $ayuda }}</p>
                </div>
            @endforeach
        </dl>

        <div class="mt-4 grid gap-4 lg:grid-cols-[3fr_2fr]">
            <article class="tarjeta p-4" aria-labelledby="rk-espera">
                <h3 id="rk-espera" class="flex items-center gap-2 text-lg font-semibold"><x-heroicon-o-clock class="size-5 text-tierra-oscura" aria-hidden="true" />Libros más esperados</h3>
                <p class="text-xs text-stone-600">Ordenados por clientes pendientes de aviso: dónde conviene reponer primero.</p>
                @if ($rankingEspera->isEmpty())
                    <p class="mt-4 rounded-lg bg-bosque-50 px-3 py-6 text-center text-sm text-stone-700">Todavía no hay clientes en lista de espera.</p>
                @else
                    <ol class="mt-3 divide-y divide-stone-200">
                        @foreach ($rankingEspera as $i => $fila)
                            @php $libro = $fila['libro']; $agotado = $libro->formato->permiteFisico && $libro->existenciasFisicas === 0; @endphp
                            <li class="flex flex-wrap items-center gap-3 py-3">
                                <span class="grid size-7 shrink-0 place-items-center rounded-full bg-bosque-100 text-sm font-bold text-bosque-800" aria-label="Puesto {{ $i + 1 }}">{{ $i + 1 }}</span>
                                <x-portada :libro="$libro" mini class="w-10 shrink-0" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-medium text-tinta">{{ $libro->titulo }}</p>
                                    <p class="text-xs text-stone-600">ISBN {{ $libro->isbn }} · {{ $agotado ? 'agotado' : $libro->existenciasFisicas.' en existencia' }} · desde {{ $fila['masAntigua']->format('d/m/Y') }}</p>
                                    <p class="mt-1 flex flex-wrap gap-1.5 text-xs font-medium">
                                        <span class="insignia bg-bosque-100 text-bosque-800">{{ $fila['pendientes'] }} {{ $fila['pendientes'] === 1 ? 'pendiente' : 'pendientes' }}</span>
                                        <span class="insignia bg-sky-50 text-sky-800 ring-1 ring-sky-200">{{ $fila['notificados'] }} {{ $fila['notificados'] === 1 ? 'notificado' : 'notificados' }}</span>
                                        @if ($fila['reposicionId'])
                                            <span class="insignia border border-tierra bg-white text-tierra-oscura">Reposición en borrador</span>
                                        @elseif ($agotado)
                                            <span class="insignia bg-red-50 text-red-800 ring-1 ring-red-200">Sin pedir</span>
                                        @endif
                                    </p>
                                </div>
                                @if ($fila['reposicionId'])
                                    <a href="{{ route('reposiciones.show', $fila['reposicionId']) }}" class="boton-secundario shrink-0"><x-heroicon-o-eye class="size-4" aria-hidden="true" />Ver reposición<span class="sr-only"> de {{ $libro->titulo }}</span></a>
                                @elseif ($libro->formato->permiteFisico)
                                    <a href="{{ route('reposiciones.create', ['libro' => $libro->libroId]) }}" class="boton-primario shrink-0"><x-heroicon-o-truck class="size-4" aria-hidden="true" />Crear reposición<span class="sr-only"> de {{ $libro->titulo }}</span></a>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif
            </article>

            <article class="tarjeta p-4" aria-labelledby="rk-fav">
                <h3 id="rk-fav" class="flex items-center gap-2 text-lg font-semibold"><x-heroicon-o-heart class="size-5 text-tierra-oscura" aria-hidden="true" />Más guardados en favoritos</h3>
                <p class="text-xs text-stone-600">Los títulos con más interés acumulado.</p>
                @if ($masFavoritos->isEmpty())
                    <p class="mt-4 rounded-lg bg-bosque-50 px-3 py-6 text-center text-sm text-stone-700">Aún no hay libros guardados en favoritos.</p>
                @else
                    @php $tope = max(1, $masFavoritos->max('favoritos')); @endphp
                    <ol class="mt-3 space-y-3">
                        @foreach ($masFavoritos as $i => $fila)
                            <li>
                                <div class="flex items-center gap-3">
                                    <x-portada :libro="$fila['libro']" mini class="w-9 shrink-0" />
                                    <div class="min-w-0 flex-1">
                                        <p class="flex items-baseline justify-between gap-2 text-sm"><span class="truncate font-medium text-tinta">{{ $i + 1 }}. {{ $fila['libro']->titulo }}</span><span class="shrink-0 font-semibold tabular-nums">{{ $fila['favoritos'] }}</span></p>
                                        <div class="mt-1 h-2 overflow-hidden rounded-full bg-bosque-100" role="img" aria-label="{{ $fila['favoritos'] }} de {{ $tope }} favoritos del libro con más interés">
                                            <div class="h-full rounded-full bg-bosque-500" style="width: {{ round($fila['favoritos'] / $tope * 100) }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </article>
        </div>
    </section>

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
