{{--
    Barra de búsqueda y filtros común a todos los listados.

    Distribución centrada: [ Buscar ][ filtros del módulo… ][ Ordenar por ][ Por página ]
    y debajo, en su propia fila, [ resumen · Limpiar · Buscar ].
    Con JavaScript se actualiza sola (resources/js/listado-dinamico.js); sin él funciona como GET normal.
--}}
@props([
    'action', 'region', 'etiqueta', 'ayuda' => 'Buscar', 'filtros' => [], 'span' => 0,
    'ordenes' => null, 'chips' => true, 'porPagina' => true,
])
@php
    $opcionesPagina = \App\Http\Requests\ListadoRequest::POR_PAGINA;
@endphp
<section class="tarjeta filtros-caja" aria-label="{{ $etiqueta }}">
    <div class="filtros-cabecera flex items-center justify-center gap-3 rounded-t-xl px-4 py-3">
        <span class="filtros-sello grid size-9 shrink-0 place-items-center rounded-full"><x-heroicon-o-adjustments-horizontal class="size-5" aria-hidden="true" /></span>
        <div class="min-w-0">
            <h2 class="text-base font-semibold leading-tight">Buscar y filtrar</h2>
            <p class="text-xs text-stone-600">Los resultados se actualizan solos.</p>
        </div>
        <x-heroicon-o-book-open class="filtros-adorno" aria-hidden="true" />
    </div>
    <form method="GET" action="{{ $action }}" data-list-form data-region="{{ $region }}" @if (! $chips) data-sin-chips @endif
          class="flex flex-wrap items-end justify-center gap-3 p-4" role="search" aria-label="{{ $etiqueta }}">
        <div class="w-full min-w-0 sm:w-auto sm:max-w-xl sm:flex-[1_1_16rem]">
            <label for="q" class="etiqueta filtro-rotulo"><x-heroicon-o-magnifying-glass class="size-3.5" aria-hidden="true" />Buscar</label>
            <div class="relative">
                <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3 top-1/2 mt-0.5 size-5 -translate-y-1/2 text-stone-500" aria-hidden="true" />
                <input id="q" type="search" name="q" value="{{ $filtros['q'] ?? '' }}" maxlength="100" placeholder="{{ $ayuda }}" class="campo rounded-full pl-10" autocomplete="off" enterkeyhint="search">
            </div>
        </div>

        {{ $slot }}

        @if ($ordenes)
            <x-filtro name="orden" label="Ordenar por" :vacio="false" :valor="$filtros['orden'] ?? array_key_first($ordenes)" :opciones="$ordenes" />
        @endif
        @if ($porPagina)
            <x-filtro name="per_page" label="Por página" :vacio="false" :valor="$filtros['per_page'] ?? 15" :opciones="array_combine($opcionesPagina, $opcionesPagina)" />
        @endif

        <div class="flex w-full flex-wrap items-center justify-center gap-3">
            <div class="w-full text-center sm:w-auto"><p data-list-status role="status" aria-live="polite" class="filtros-total"></p></div>
            <div class="flex gap-2">
                <a href="{{ $action }}" class="boton-secundario" data-list-limpiar><x-heroicon-o-arrow-path class="size-4" aria-hidden="true" />Limpiar</a>
                <button type="submit" class="boton-primario min-w-28"><x-heroicon-o-magnifying-glass class="size-4" aria-hidden="true" />Buscar</button>
            </div>
        </div>

        @if ($chips)
            <div data-chips hidden class="flex w-full flex-wrap items-center justify-center gap-2 border-t border-bosque-100 pt-3" role="group" aria-label="Filtros aplicados"></div>
        @endif
    </form>
</section>
