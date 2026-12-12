@props(['estado'])
@php
    $colores = [
        'PENDIENTE' => 'bg-bosque-100 text-bosque-800 ring-bosque-300',
        'NOTIFICADO' => 'bg-sky-50 text-sky-800 ring-sky-200',
        'COMPRADO' => 'bg-[#F3E9DF] text-tierra-oscura ring-tierra/50 dark:bg-[#3D2A3A]',
    ];
@endphp
<span class="inline-flex whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $colores[$estado->codigo] ?? 'bg-stone-100 text-stone-800 ring-stone-300' }}">
    {{ $estado->nombre }}
</span>
