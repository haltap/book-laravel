{{-- Título de un módulo del panel: sello de biblioteca, rótulo, título y doble filete. El slot lleva las acciones. --}}
@props(['titulo', 'rotulo', 'icono', 'nota' => null])
<header class="encabezado-modulo no-sello-impreso">
    <span class="sello-modulo" aria-hidden="true"><x-dynamic-component :component="'heroicon-o-'.$icono" class="size-7" /></span>
    <div class="min-w-0 grow">
        <p class="rotulo-modulo">{{ $rotulo }}</p>
        <h1 class="titulo-modulo">{{ $titulo }}</h1>
        @if ($nota)<p class="text-sm text-stone-600">{{ $nota }}</p>@endif
    </div>
    @if ($slot->isNotEmpty())<div class="no-imprimir flex flex-wrap gap-2">{{ $slot }}</div>@endif
</header>
