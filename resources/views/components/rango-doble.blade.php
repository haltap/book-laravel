@props([
    'titulo',
    'nombreMin', 'nombreMax',
    'etiquetaMin', 'etiquetaMax',
    'min', 'max', 'paso' => 1,
    'valorMin' => null, 'valorMax' => null,
    'prefijo' => '',
    'ayuda' => null,
])
{{--
    Rango con dos tiradores (barra) y dos campos numéricos sincronizados.
    Los campos numéricos son los que viajan en la URL: vacíos significa «sin límite»,
    por eso funciona igual sin JavaScript. Los extremos de la barra son los valores reales del catálogo.
--}}
@php
    $error = $errors->first($nombreMin) ?: $errors->first($nombreMax);
    $idMin = 'rango-'.$nombreMin;
    $idMax = 'rango-'.$nombreMax;
@endphp
<fieldset {{ $attributes->merge(['class' => 'min-w-0']) }} data-rango data-min="{{ $min }}" data-max="{{ $max }}">
    <legend class="etiqueta flex w-full items-baseline justify-between gap-2">
        <span>{{ $titulo }}</span>
        <span class="text-xs font-normal text-stone-500" data-rango-resumen aria-hidden="true"></span>
    </legend>
    <div class="rango-doble" aria-hidden="true">
        <div class="rango-pista"><div class="rango-activo" data-rango-activo></div></div>
        <input type="range" tabindex="-1" min="{{ $min }}" max="{{ $max }}" step="{{ $paso }}" value="{{ $valorMin ?? $min }}" data-rango-a>
        <input type="range" tabindex="-1" min="{{ $min }}" max="{{ $max }}" step="{{ $paso }}" value="{{ $valorMax ?? $max }}" data-rango-b>
    </div>
    <div class="mt-2 grid grid-cols-2 gap-2">
        <div>
            <label for="{{ $idMin }}" class="sr-only">{{ $etiquetaMin }}</label>
            <div class="relative">
                @if ($prefijo)<span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-stone-500" aria-hidden="true">{{ $prefijo }}</span>@endif
                <input id="{{ $idMin }}" type="number" name="{{ $nombreMin }}" value="{{ $valorMin }}" min="{{ $min }}" max="{{ $max }}" step="1" inputmode="numeric" placeholder="{{ $min }}" class="campo {{ $prefijo ? 'pl-8' : '' }}" autocomplete="off" data-rango-min @if ($error) aria-invalid="true" aria-describedby="error-{{ $nombreMin }}" @endif>
            </div>
        </div>
        <div>
            <label for="{{ $idMax }}" class="sr-only">{{ $etiquetaMax }}</label>
            <div class="relative">
                @if ($prefijo)<span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-stone-500" aria-hidden="true">{{ $prefijo }}</span>@endif
                <input id="{{ $idMax }}" type="number" name="{{ $nombreMax }}" value="{{ $valorMax }}" min="{{ $min }}" max="{{ $max }}" step="1" inputmode="numeric" placeholder="{{ $max }}" class="campo {{ $prefijo ? 'pl-8' : '' }}" autocomplete="off" data-rango-max @if ($error) aria-invalid="true" aria-describedby="error-{{ $nombreMin }}" @endif>
            </div>
        </div>
    </div>
    @if ($error)<p id="error-{{ $nombreMin }}" class="mt-1 text-xs text-red-700 dark:text-red-300">{{ $error }}</p>@endif
</fieldset>
