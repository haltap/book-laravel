{{-- Portada ilustrativa (el catálogo no guarda imágenes). Decorativa: el título ya está en la ficha. --}}
@props(['libro'])
@php
    $tonos = ['bg-[#2b1a2e]', 'bg-[#7c2d12]', 'bg-[#14463a]', 'bg-[#1e3a5f]', 'bg-[#6b2146]', 'bg-[#4a3b1f]', 'bg-[#33415c]', 'bg-[#8a3b12]'];
@endphp
<div aria-hidden="true" {{ $attributes->class(['relative flex aspect-[3/4] flex-col justify-between overflow-hidden rounded-r-lg rounded-l-sm p-3 pl-5 text-amber-50 shadow-md', $tonos[$libro->categoriaId % count($tonos)]]) }}>
    <span class="absolute inset-y-0 left-0 w-2 bg-black/25"></span>
    <span class="h-1 w-8 bg-coral"></span>
    <span class="font-display text-base font-semibold leading-tight line-clamp-4 sm:text-xl">{{ $libro->titulo }}</span>
    <span class="text-xs text-amber-100 line-clamp-2">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</span>
</div>
