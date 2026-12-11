@props(['estado'])
@php
    $colores = [
        'PENDIENTE' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'NOTIFICADO' => 'bg-sky-50 text-sky-800 ring-sky-200',
        'COMPRADO' => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
    ];
@endphp
<span class="inline-flex whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $colores[$estado->codigo] ?? 'bg-stone-100 text-stone-800 ring-stone-300' }}">
    {{ $estado->nombre }}
</span>
