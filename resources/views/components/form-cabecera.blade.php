{{-- Cabecera común de los formularios: ruta, icono, título y explicación. --}}
@props(['volver', 'rotulo', 'titulo', 'icono'])
<nav aria-label="Ruta" class="flex items-center gap-2 text-sm text-stone-600">
    <a href="{{ $volver }}" class="accion" title="Volver" aria-label="Volver a {{ mb_strtolower($rotulo) }}"><x-heroicon-o-arrow-left class="size-5" aria-hidden="true" /></a>
    <a href="{{ $volver }}" class="font-medium hover:underline">{{ $rotulo }}</a>
</nav>
<header class="mt-2 flex items-center gap-3">
    <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-bosque-100 text-bosque-700"><x-dynamic-component :component="'heroicon-o-'.$icono" class="size-6" aria-hidden="true" /></span>
    <div class="min-w-0">
        <h1 class="text-2xl font-semibold leading-tight tracking-tight">{{ $titulo }}</h1>
        <p class="max-w-2xl text-sm text-stone-600">{{ $slot }}</p>
    </div>
</header>
