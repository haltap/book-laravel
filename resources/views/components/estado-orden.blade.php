@props(['estado'])
@php
    $colores = [
        'PENDIENTE' => 'bg-stone-100 text-stone-800 ring-stone-300',
        'CONFIRMADA' => 'bg-sky-50 text-sky-800 ring-sky-200',
        'FACTURADA' => 'bg-violet-50 text-violet-800 ring-violet-200',
        'ENVIADA' => 'bg-bosque-50 text-bosque-800 ring-bosque-200',
        'ENTREGADA' => 'bg-bosque-50 text-bosque-800 ring-bosque-200',
        'CANCELADA' => 'bg-red-50 text-red-800 ring-red-200',
    ];
@endphp
<span class="inline-flex whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $colores[$estado->codigo] ?? 'bg-stone-100 text-stone-800 ring-stone-300' }}">
    {{ $estado->nombre }}
</span>
