@props(['porcentaje'])
@php $valor = (float) $porcentaje; @endphp
<div {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}>
    <div class="h-2 w-full min-w-16 overflow-hidden rounded-full bg-stone-200" role="progressbar"
         aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $valor }}" aria-label="Avance de lectura">
        <div class="h-full rounded-full {{ $valor >= 100 ? 'bg-bosque-600' : 'bg-bosque-600' }}" style="width: {{ min(100, max(0, $valor)) }}%"></div>
    </div>
    <span class="min-w-14 shrink-0 whitespace-nowrap text-right text-xs font-semibold tabular-nums text-stone-600">{{ rtrim(rtrim(number_format($valor, 2), '0'), '.') }} %</span>
</div>
