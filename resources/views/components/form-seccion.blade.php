{{-- Bloque numerado de un formulario: título, ayuda corta y sus campos en dos columnas. --}}
@props(['numero', 'titulo', 'ayuda' => null])
<section {{ $attributes->class(['tarjeta p-5']) }} aria-labelledby="seccion-{{ $numero }}">
    <div class="flex items-start gap-3 border-b border-stone-100 pb-3">
        <span class="grid size-7 shrink-0 place-items-center rounded-full bg-bosque-700 text-sm font-bold text-white" aria-hidden="true">{{ $numero }}</span>
        <div>
            <h2 id="seccion-{{ $numero }}" class="text-base font-semibold leading-7">{{ $titulo }}</h2>
            @if ($ayuda)<p class="text-xs text-stone-600">{{ $ayuda }}</p>@endif
        </div>
    </div>
    <div class="mt-4 grid gap-4 sm:grid-cols-2">{{ $slot }}</div>
</section>
