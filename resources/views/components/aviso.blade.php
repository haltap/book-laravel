@props(['tipo' => 'info', 'titulo' => null, 'cerrable' => true])
{{--
    Aviso uniforme (éxito, error, advertencia, información) con icono, texto y botón de cierre.
    Los errores y advertencias usan role="alert" (se leen de inmediato); el resto role="status".
    El botón de cierre solo aparece con JavaScript (sin JS el aviso simplemente se queda).
--}}
@php
    $estilos = [
        'exito' => ['caja' => 'border-bosque-300 border-l-bosque-700 bg-bosque-50 text-tinta', 'icono' => 'text-bosque-700', 'rol' => 'status'],
        'error' => ['caja' => 'border-red-200 border-l-red-700 bg-red-50 text-red-900', 'icono' => 'text-red-700', 'rol' => 'alert'],
        'advertencia' => ['caja' => 'border-tierra/50 border-l-tierra-oscura bg-[#F7EEE3] text-tierra-oscura dark:bg-[#3B3A22]', 'icono' => 'text-tierra-oscura', 'rol' => 'alert'],
        'info' => ['caja' => 'border-bosque-300 border-l-bosque-500 bg-white text-tinta', 'icono' => 'text-bosque-500', 'rol' => 'status'],
    ];
    $e = $estilos[$tipo] ?? $estilos['info'];
@endphp
<div data-aviso role="{{ $e['rol'] }}" {{ $attributes->class(['flex items-start gap-3 rounded-lg border border-l-4 px-4 py-3 text-sm shadow-sm', $e['caja']]) }}>
    @switch($tipo)
        @case('exito') <x-heroicon-o-check-circle class="mt-0.5 size-5 shrink-0 {{ $e['icono'] }}" aria-hidden="true" /> @break
        @case('error') <x-heroicon-o-x-circle class="mt-0.5 size-5 shrink-0 {{ $e['icono'] }}" aria-hidden="true" /> @break
        @case('advertencia') <x-heroicon-o-exclamation-triangle class="mt-0.5 size-5 shrink-0 {{ $e['icono'] }}" aria-hidden="true" /> @break
        @default <x-heroicon-o-information-circle class="mt-0.5 size-5 shrink-0 {{ $e['icono'] }}" aria-hidden="true" />
    @endswitch
    <div class="min-w-0 flex-1">
        @if ($titulo)<p class="font-semibold">{{ $titulo }}</p>@endif
        {{ $slot }}
    </div>
    @if ($cerrable)
        <button type="button" hidden data-cerrar-aviso class="-m-1 shrink-0 rounded-md p-1 opacity-70 hover:bg-black/5 hover:opacity-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-bosque-700">
            <x-heroicon-o-x-mark class="size-5" aria-hidden="true" /><span class="sr-only">Cerrar aviso</span>
        </button>
    @endif
</div>
