{{--
    Barra de búsqueda y filtros común a todos los listados.

    Distribución (12 columnas en escritorio, 2 en tableta, 1 en móvil):
      [ Buscar ][ filtros del módulo… ][ Ordenar por ][ Por página ][ resumen · Limpiar · Buscar ]
    Los botones ocupan lo que sobra de la última fila (o una fila propia), nunca quedan sueltos.
    Con JavaScript se actualiza sola (resources/js/listado-dinamico.js); sin él funciona como GET normal.

    $span: columnas que suman los filtros del módulo (slot), para repartir bien la última fila.
--}}
@props([
    'action', 'region', 'etiqueta', 'ayuda' => 'Buscar', 'filtros' => [], 'span' => 0,
    'ordenes' => null, 'chips' => true, 'porPagina' => true,
])
@php
    $columnas = [2 => 'lg:col-span-2', 3 => 'lg:col-span-3', 4 => 'lg:col-span-4', 5 => 'lg:col-span-5', 6 => 'lg:col-span-6', 7 => 'lg:col-span-7',
        8 => 'lg:col-span-8', 9 => 'lg:col-span-9', 10 => 'lg:col-span-10', 11 => 'lg:col-span-11', 12 => 'lg:col-span-12'];
    $otros = $span + ($ordenes ? 2 : 0) + ($porPagina ? 2 : 0); // filtros + orden + por página
    $buscar = 4;
    $resto = 12 - (($buscar + $otros) % 12 ?: 12);   // columnas libres en la última fila
    $resto = $resto === 0 ? 12 : $resto;
    if (($buscar + $otros) % 12 === 0) { $resto = 12; }
    if ($resto < 4) { $buscar += $resto; $resto = 12; } // un hueco pequeño lo absorbe la búsqueda
    $opcionesPagina = \App\Http\Requests\ListadoRequest::POR_PAGINA;
@endphp
<section class="tarjeta p-4" aria-label="{{ $etiqueta }}">
    <form method="GET" action="{{ $action }}" data-list-form data-region="{{ $region }}" @if (! $chips) data-sin-chips @endif
          class="grid grid-cols-2 gap-x-3 gap-y-3 lg:grid-cols-12" role="search" aria-label="{{ $etiqueta }}">
        <div class="min-w-0 col-span-2 {{ $columnas[$buscar] }}">
            <label for="q" class="etiqueta">Buscar</label>
            <div class="relative">
                <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3 top-1/2 mt-0.5 size-5 -translate-y-1/2 text-stone-500" aria-hidden="true" />
                <input id="q" type="search" name="q" value="{{ $filtros['q'] ?? '' }}" maxlength="100" placeholder="{{ $ayuda }}" class="campo pl-10" autocomplete="off" enterkeyhint="search">
            </div>
        </div>

        {{ $slot }}

        @if ($ordenes)
            <x-filtro name="orden" label="Ordenar por" :vacio="false" :valor="$filtros['orden'] ?? array_key_first($ordenes)" :opciones="$ordenes" />
        @endif
        @if ($porPagina)
            <x-filtro name="per_page" label="Por página" :vacio="false" :valor="$filtros['per_page'] ?? 15" :opciones="array_combine($opcionesPagina, $opcionesPagina)" />
        @endif

        <div class="flex flex-wrap items-end justify-between gap-x-4 gap-y-2 col-span-2 {{ $columnas[$resto] }}">
            <p data-list-status role="status" aria-live="polite" class="min-h-5 flex-1 self-center text-sm font-medium text-stone-700"></p>
            <div class="flex gap-2">
                <a href="{{ $action }}" class="boton-secundario" data-list-limpiar><x-heroicon-o-arrow-path class="size-4" aria-hidden="true" />Limpiar</a>
                <button type="submit" class="boton-primario min-w-28"><x-heroicon-o-magnifying-glass class="size-4" aria-hidden="true" />Buscar</button>
            </div>
        </div>

        @if ($chips)
            <div data-chips hidden class="flex flex-wrap items-center gap-2 border-t border-bosque-100 pt-3 col-span-2 lg:col-span-12" role="group" aria-label="Filtros aplicados"></div>
        @endif
    </form>
</section>
