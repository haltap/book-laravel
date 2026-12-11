@props(['estado'])
@php
    $colores = [
        'BORRADOR' => 'bg-stone-100 text-stone-800 ring-stone-300',
        'CONFIRMADA' => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
        'ANULADA' => 'bg-red-50 text-red-800 ring-red-200',
    ];
@endphp
<span class="inline-flex whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $colores[$estado->codigo] ?? 'bg-stone-100 text-stone-800 ring-stone-300' }}">
    {{ $estado->nombre }}
</span>
