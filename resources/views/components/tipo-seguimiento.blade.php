@props(['tipo'])
@if ($tipo->codigo === 'FAVORITO')
    <span class="inline-flex items-center gap-1 whitespace-nowrap text-rose-700">
        <svg aria-hidden="true" viewBox="0 0 20 20" class="size-4 fill-current"><path d="M10 17.5 8.8 16.4C4.5 12.6 1.7 10 1.7 6.9 1.7 4.4 3.6 2.5 6.1 2.5c1.4 0 2.8.7 3.9 1.7 1.1-1 2.5-1.7 3.9-1.7 2.5 0 4.4 1.9 4.4 4.4 0 3.1-2.8 5.7-7.1 9.5z"/></svg>
        Favorito
    </span>
@else
    <span class="inline-flex items-center gap-1 whitespace-nowrap text-sky-800">
        <svg aria-hidden="true" viewBox="0 0 20 20" class="size-4 fill-none stroke-current" stroke-width="1.8"><circle cx="10" cy="10" r="7.5"/><path d="M10 5.8V10l2.8 1.8" stroke-linecap="round"/></svg>
        En espera
    </span>
@endif
