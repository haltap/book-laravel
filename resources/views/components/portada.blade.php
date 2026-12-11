{{-- Portada ilustrativa (el catálogo no guarda imágenes). Decorativa: el título ya está en la ficha.
     Proporción fija 3:4; dentro de un contenedor «group» se acerca suavemente al pasar el cursor. --}}
@props(['libro', 'mini' => false])
@php
    $tonos = ['bg-[#2b1a2e]', 'bg-[#7c2d12]', 'bg-[#14463a]', 'bg-[#1e3a5f]', 'bg-[#6b2146]', 'bg-[#4a3b1f]', 'bg-[#33415c]', 'bg-[#8a3b12]'];
    $tono = $tonos[$libro->categoriaId % count($tonos)];
@endphp
<div aria-hidden="true" {{ $attributes->class(['relative aspect-[3/4] overflow-hidden rounded-r-lg rounded-l-sm text-amber-50 shadow-md']) }}>
    <div @class(['flex h-full flex-col justify-between transition-transform duration-300 ease-out group-hover:scale-105', $tono, 'p-1.5 pl-3' => $mini, 'p-3 pl-5' => ! $mini])>
        <span @class(['absolute inset-y-0 left-0 bg-black/25', 'w-1' => $mini, 'w-2' => ! $mini])></span>
        <span @class(['h-1 bg-coral', 'w-4' => $mini, 'w-8' => ! $mini])></span>
        @if ($mini)
            <span class="font-display text-lg font-bold">{{ mb_substr($libro->titulo, 0, 1) }}</span>
        @else
            <span class="line-clamp-4 font-display text-base font-semibold leading-tight sm:text-xl">{{ $libro->titulo }}</span>
            <span class="line-clamp-2 text-xs text-amber-100">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</span>
        @endif
    </div>
</div>
