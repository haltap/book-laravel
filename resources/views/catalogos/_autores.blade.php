{{-- Autores como tarjetas: retrato (o iniciales), datos clave y acciones. --}}
<ul class="grid gap-4 md:grid-cols-2 xl:grid-cols-3" aria-label="Autores">
    @foreach ($registros as $autor)
        @php
            $retrato = $catalogo->imagen($autor);
            $iniciales = collect(preg_split('/\s+/', trim($autor->nombreCompleto)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('');
        @endphp
        <li class="ficha-autor">
            <span class="retrato" aria-hidden="true">
                @if ($retrato)
                    <img src="{{ $retrato }}" alt="" width="112" height="168" loading="lazy" decoding="async">
                @else
                    {{ $iniciales }}
                @endif
            </span>
            <div class="flex min-w-0 flex-col gap-1.5 p-3.5">
                <h2 class="obra-titulo text-lg leading-tight text-tinta"><a href="{{ route('autores.show', $autor->autorId) }}" class="hover:underline">{{ $autor->nombreCompleto }}</a></h2>
                <p class="text-sm text-stone-600">
                    {{ $autor->nacionalidad ?: 'Nacionalidad sin registrar' }}@if ($autor->anioNacimiento) · n. {{ $autor->anioNacimiento }}@endif
                </p>
                @if (filled($autor->biografia))
                    <p class="line-clamp-2 text-xs italic text-stone-600" title="{{ $autor->biografia }}">{{ $autor->biografia }}</p>
                @endif
                <div class="mt-auto flex flex-wrap items-center gap-1.5 pt-1.5">
                    <span class="conteo text-xs"><x-heroicon-o-book-open class="size-3.5" aria-hidden="true" />{{ $autor->libros_count }} {{ $autor->libros_count === 1 ? 'libro' : 'libros' }}</span>
                    <span class="pildora pildora-{{ $autor->activo ? 'ok' : 'neutro' }}">{{ $autor->activo ? 'Activo' : 'Inactivo' }}</span>
                    <span class="ml-auto">@include('catalogos._acciones', ['registro' => $autor])</span>
                </div>
            </div>
        </li>
    @endforeach
</ul>
