@props(['estado'])
<span class="inline-flex whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $estado->codigo === 'ACTIVA' ? 'bg-bosque-50 text-bosque-800 ring-bosque-200' : 'bg-red-50 text-red-800 ring-red-200' }}">
    {{ $estado->nombre }}
</span>
