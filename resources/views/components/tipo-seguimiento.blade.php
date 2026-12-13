@props(['tipo'])
@if ($tipo->codigo === 'FAVORITO')
    <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-800 ring-1 ring-inset ring-red-200">
        <x-heroicon-s-heart class="size-3.5" aria-hidden="true" />Favorito
    </span>
@else
    <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-sky-50 px-2 py-0.5 text-xs font-medium text-sky-800 ring-1 ring-inset ring-sky-200">
        <x-heroicon-o-clock class="size-3.5" aria-hidden="true" />Lista de deseados
    </span>
@endif
