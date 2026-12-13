{{-- Autores como tarjetas: retrato (o portada de su obra), datos clave y acciones. --}}
<ul class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Autores">
    @foreach ($registros as $autor)
        @php
            $retrato = $catalogo->imagen($autor) ?? $catalogo->imagenRespaldo($autor, true);
            $iniciales = collect(preg_split('/\s+/', trim($autor->nombreCompleto)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('');
        @endphp
        <li class="tarjeta group flex flex-col gap-3 p-4 transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center gap-4">
                <span class="relative grid size-20 shrink-0 place-items-center overflow-hidden rounded-full bg-bosque-100 text-xl font-semibold text-bosque-800 ring-2 ring-bosque-300 dark:ring-[#A78A7F]" aria-hidden="true">
                    @if ($retrato)
                        <img src="{{ $retrato }}" alt="" width="80" height="80" loading="lazy" decoding="async" class="size-full object-cover object-[50%_25%]">
                    @else
                        {{ $iniciales }}
                    @endif
                </span>
                <div class="min-w-0">
                    <h2 class="truncate text-base font-semibold leading-tight text-tinta"><a href="{{ route('autores.show', $autor->autorId) }}" class="hover:underline">{{ $autor->nombreCompleto }}</a></h2>
                    <p class="mt-0.5 truncate text-sm text-stone-600">
                        {{ $autor->nacionalidad ?: 'Nacionalidad sin registrar' }}@if ($autor->anioNacimiento) · n. {{ $autor->anioNacimiento }}@endif
                    </p>
                    <div class="mt-2 flex flex-wrap items-center gap-1.5">
                        <span class="insignia border border-bosque-300 bg-bosque-100 text-bosque-800"><x-heroicon-o-book-open class="size-3.5" aria-hidden="true" />{{ $autor->libros_count }} {{ $autor->libros_count === 1 ? 'libro' : 'libros' }}</span>
                        @unless ($autor->activo)<span class="insignia bg-stone-200 text-stone-800">Inactivo</span>@endunless
                    </div>
                </div>
            </div>
            @if (filled($autor->biografia))
                <p class="line-clamp-2 text-sm text-stone-600">{{ $autor->biografia }}</p>
            @endif
            <div class="mt-auto flex items-center gap-3 border-t border-stone-200 pt-3 text-sm dark:border-white/10">
                <a href="{{ route('autores.show', $autor->autorId) }}" class="font-medium text-bosque-800 hover:underline">Ver<span class="sr-only"> {{ $autor->nombreCompleto }}</span></a>
                <a href="{{ route('autores.edit', $autor->autorId) }}" class="font-medium text-bosque-800 hover:underline">Editar<span class="sr-only"> {{ $autor->nombreCompleto }}</span></a>
            </div>
        </li>
    @endforeach
</ul>
