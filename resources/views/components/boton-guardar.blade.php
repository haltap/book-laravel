{{-- Favorito o lista de deseados: marca y desmarca sin salir de la página (guardar.js). --}}
@props(['libro', 'tipo' => 'FAVORITO', 'activo' => false, 'compacto' => false, 'dinamico' => false])
@php
    $favorito = $tipo === 'FAVORITO';
    [$no, $si] = $favorito ? ['Guardar en favoritos', 'Guardado'] : ['Añadir a deseados', 'En su lista de deseados'];
    $texto = $activo ? $si : $no;
@endphp
<form method="POST" action="{{ route('estanteria.guardar') }}" @if ($dinamico) data-guardar @endif>
    @csrf
    <input type="hidden" name="libroId" value="{{ $libro->libroId }}">
    <input type="hidden" name="tipo" value="{{ $tipo }}">
    <button type="submit" @class(['boton-guardar', 'boton-icono border border-stone-300' => $compacto, 'boton-secundario' => ! $compacto])
            aria-pressed="{{ $activo ? 'true' : 'false' }}" title="{{ $texto }}">
        <span class="boton-guardar-icono" aria-hidden="true">
            <x-dynamic-component :component="'heroicon-o-'.($favorito ? 'heart' : 'bell')" class="size-5 sin-marcar" />
            <x-dynamic-component :component="'heroicon-s-'.($favorito ? 'heart' : 'bell')" class="size-5 marcado" />
        </span>
        <span data-guardar-texto data-si="{{ $si }}" data-no="{{ $no }}" @class(['sr-only' => $compacto])>{{ $texto }}</span>
        @if ($compacto)<span class="sr-only">: {{ $libro->titulo }}</span>@endif
    </button>
</form>
