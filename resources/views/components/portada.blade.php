{{-- Portada ilustrativa mientras el libro no tenga imagen. Decorativa: el título ya está en la ficha.
     Proporción fija 2:3 (libro); dentro de un contenedor «group» se acerca suavemente al pasar el cursor.
     Cada par fondo/texto cumple contraste AA. --}}
@props(['libro', 'mini' => false, 'detalle' => false])
@php
    $tonos = ['bg-bosque-100 text-tinta', 'bg-bosque-700 text-white', 'bg-tinta text-papel', 'bg-tierra-oscura text-white', 'bg-bosque-300 text-tinta', 'bg-bosque-800 text-white', 'bg-bosque-200 text-tinta', 'bg-[#5c4129] text-white'];
    $tono = $tonos[$libro->categoriaId % count($tonos)];
    // Motivo decorativo por categoría (trazo suave sobre el color de fondo; el texto conserva su contraste).
    $motivos = [
        '<path d="M0 50q10-8 20 0t20 0t20 0M0 58q10-8 20 0t20 0t20 0M0 66q10-8 20 0t20 0t20 0M0 74q10-8 20 0t20 0t20 0"/>',
        '<circle cx="60" cy="80" r="14"/><circle cx="60" cy="80" r="26"/><circle cx="60" cy="80" r="38"/><circle cx="60" cy="80" r="50"/>',
        '<path d="M-10 90L50 20M0 90L60 20M10 90L70 20M20 90L80 20M30 90L90 20"/>',
        '<g fill="currentColor" stroke="none"><circle cx="8" cy="52" r="1.4"/><circle cx="20" cy="52" r="1.4"/><circle cx="32" cy="52" r="1.4"/><circle cx="44" cy="52" r="1.4"/><circle cx="56" cy="52" r="1.4"/><circle cx="14" cy="62" r="1.4"/><circle cx="26" cy="62" r="1.4"/><circle cx="38" cy="62" r="1.4"/><circle cx="50" cy="62" r="1.4"/><circle cx="8" cy="72" r="1.4"/><circle cx="20" cy="72" r="1.4"/><circle cx="32" cy="72" r="1.4"/><circle cx="44" cy="72" r="1.4"/><circle cx="56" cy="72" r="1.4"/></g>',
        '<path d="M-5 80L15 52L28 68L42 44L65 80Z"/><path d="M-5 80L10 64L20 74L30 60L45 80"/>',
        '<ellipse cx="22" cy="62" rx="5" ry="14" transform="rotate(-35 22 62)"/><ellipse cx="38" cy="62" rx="5" ry="14" transform="rotate(35 38 62)"/><ellipse cx="30" cy="60" rx="5" ry="16"/>',
        '<path d="M30 40l12 12-12 12-12-12zM30 56l12 12-12 12-12-12z"/><path d="M6 64l12 12-12 12M54 64l-12 12 12 12"/>',
        '<path d="M5 80a25 25 0 0150 0M13 80a17 17 0 0134 0M21 80a9 9 0 0118 0"/>',
    ];
    $motivo = $motivos[$libro->categoriaId % count($motivos)];
@endphp
<div aria-hidden="true" {{ $attributes->class(['relative aspect-[2/3] overflow-hidden rounded-r-lg rounded-l-sm bg-bosque-100 shadow-md ring-1 ring-black/10 dark:ring-white/15']) }}>
    @if ($libro->rutaPortada)
        {{-- object-cover sobre una caja 2:3 (proporción de libro): sin franjas ni deformación. --}}
        <img src="{{ route('portadas.show', array_filter(['libro' => $libro->libroId, 'm' => $detalle ? null : 1, 'v' => $libro->fechaActualizacion?->timestamp])) }}" alt="" loading="{{ $detalle ? 'eager' : 'lazy' }}" decoding="async"
             class="size-full object-cover transition-transform duration-300 ease-out group-hover:scale-105">
    @else
    <div @class(['flex h-full flex-col justify-between transition-transform duration-300 ease-out group-hover:scale-105', $tono, 'p-1.5 pl-3' => $mini, 'p-3 pl-5' => ! $mini])>
        <span @class(['absolute inset-y-0 left-0 bg-black/20', 'w-1' => $mini, 'w-2' => ! $mini])></span>
        <svg viewBox="0 0 60 80" preserveAspectRatio="xMidYMax slice" class="pointer-events-none absolute inset-0 size-full opacity-[.16]" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">{!! $motivo !!}</svg>
        <span class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/10 to-black/15"></span>
        <span @class(['relative h-1 bg-tierra', 'w-4' => $mini, 'w-8' => ! $mini])></span>
        @if ($mini)
            <span class="relative font-display text-lg font-bold">{{ mb_substr($libro->titulo, 0, 1) }}</span>
        @else
            <span class="relative line-clamp-4 font-display text-base font-semibold leading-tight sm:text-xl">{{ $libro->titulo }}</span>
            <span class="relative line-clamp-2 text-xs">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</span>
        @endif
    </div>
    @endif
</div>
