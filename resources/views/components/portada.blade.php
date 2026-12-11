{{-- Portada ilustrativa mientras el libro no tenga imagen. Decorativa: el título ya está en la ficha.
     Proporción fija 3:4; dentro de un contenedor «group» se acerca suavemente al pasar el cursor.
     Cada par fondo/texto cumple contraste AA. --}}
@props(['libro', 'mini' => false])
@php
    $tonos = ['bg-bosque-100 text-tinta', 'bg-bosque-700 text-white', 'bg-tinta text-papel', 'bg-tierra-oscura text-white', 'bg-bosque-300 text-tinta', 'bg-bosque-800 text-white', 'bg-bosque-200 text-tinta', 'bg-[#5c4129] text-white'];
    $tono = $tonos[$libro->categoriaId % count($tonos)];
@endphp
<div aria-hidden="true" {{ $attributes->class(['relative aspect-[3/4] overflow-hidden rounded-r-lg rounded-l-sm bg-bosque-100 shadow-md']) }}>
    @if ($libro->rutaPortada)
        {{-- object-contain: la portada se ve completa aunque su proporción no sea 3:4. --}}
        <img src="{{ route('portadas.show', $libro->libroId) }}?v={{ $libro->fechaActualizacion?->timestamp }}" alt="" loading="lazy" decoding="async"
             class="size-full object-contain transition-transform duration-300 ease-out group-hover:scale-105">
    @else
    <div @class(['flex h-full flex-col justify-between transition-transform duration-300 ease-out group-hover:scale-105', $tono, 'p-1.5 pl-3' => $mini, 'p-3 pl-5' => ! $mini])>
        <span @class(['absolute inset-y-0 left-0 bg-black/20', 'w-1' => $mini, 'w-2' => ! $mini])></span>
        <span @class(['h-1 bg-tierra', 'w-4' => $mini, 'w-8' => ! $mini])></span>
        @if ($mini)
            <span class="font-display text-lg font-bold">{{ mb_substr($libro->titulo, 0, 1) }}</span>
        @else
            <span class="line-clamp-4 font-display text-base font-semibold leading-tight sm:text-xl">{{ $libro->titulo }}</span>
            <span class="line-clamp-2 text-xs">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</span>
        @endif
    </div>
    @endif
</div>
