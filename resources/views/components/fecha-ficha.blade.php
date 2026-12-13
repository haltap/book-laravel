{{-- Fecha como hoja de calendario de préstamo. --}}
@props(['fecha'])
<time datetime="{{ $fecha->format('Y-m-d') }}" title="{{ $fecha->format('d/m/Y') }}" class="fecha-ficha">
    <strong>{{ $fecha->format('d') }}</strong><span>{{ rtrim($fecha->locale('es')->isoFormat('MMM'), '.') }} {{ $fecha->format('Y') }}</span>
</time>
