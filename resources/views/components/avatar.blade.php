{{-- Foto del registro o, si no tiene, sus iniciales. Decorativo: el nombre va al lado. --}}
@props(['nombre', 'src' => null])
@if ($src)
    <img src="{{ $src }}" alt="" loading="lazy" decoding="async" {{ $attributes->class(['shrink-0 rounded-full object-cover ring-2 ring-bosque-300']) }}>
@else
    <span aria-hidden="true" {{ $attributes->class(['avatar-inicial']) }}>{{ \App\Support\FichaCatalogo::iniciales($nombre) }}</span>
@endif
