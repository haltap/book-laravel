{{-- Consejos de un formulario, dibujados como un separador de libro. --}}
@props(['titulo', 'icono' => 'book-open', 'consejos' => [], 'id' => 't-lateral'])

<aside {{ $attributes->class('lg:sticky lg:top-24') }} aria-labelledby="{{ $id }}">
    <div class="separador">
        <span class="separador-cordon" aria-hidden="true"></span>
        <div class="separador-cabeza">
            <span class="separador-sello" aria-hidden="true"><x-dynamic-component :component="'heroicon-o-'.$icono" class="size-6" /></span>
            <h2 id="{{ $id }}" class="separador-titulo">{{ $titulo }}</h2>
        </div>
        <ol class="separador-notas">
            @foreach ($consejos as $consejo)
                <li>{{ $consejo }}</li>
            @endforeach
        </ol>
    </div>
    @if (trim($slot) !== '')<div class="mt-3 grid gap-2">{{ $slot }}</div>@endif
</aside>
