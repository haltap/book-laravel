{{-- Categorías y etiquetas como tarjetas: pocos datos, así que una tabla quedaba casi vacía. --}}
@php
    $registros->getCollection()->load(['libros' => fn ($q) => $q->orderBy('titulo')->limit(6)]);
    $esCategoria = $catalogo->clave() === 'categorias';
@endphp
<ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="{{ $catalogo->titulo() }}">
    @foreach ($registros as $registro)
        <li class="tarjeta kpi flex flex-col gap-3 p-4">
            <div class="flex items-start gap-3">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-bosque-100 text-bosque-700"><x-dynamic-component :component="'heroicon-o-'.($esCategoria ? 'folder' : 'tag')" class="size-6" aria-hidden="true" /></span>
                <div class="min-w-0 flex-1">
                    <h2 class="truncate text-base font-semibold leading-tight"><a href="{{ route($catalogo->clave().'.show', $registro->getKey()) }}" class="hover:underline">{{ $registro->nombre }}</a></h2>
                    <p class="mt-1 flex flex-wrap items-center gap-1.5 text-xs text-stone-600">
                        @if ($esCategoria)
                            <span class="codigo">{{ $registro->codigo }}</span><span class="truncate">{{ $registro->seccionTienda }}</span>
                        @else
                            <span class="line-clamp-1">{{ $registro->descripcion ?: 'Sin descripción' }}</span>
                        @endif
                    </p>
                </div>
                @if ($esCategoria)
                    <span class="pildora pildora-{{ $registro->estado->nombre === 'Activo' ? 'ok' : 'neutro' }}">{{ $registro->estado->nombre }}</span>
                @endif
            </div>

            <div class="flex h-16 items-stretch gap-1.5 rounded-lg border-b-4 border-tierra/60 bg-stone-50 px-2 pt-2">
                @forelse ($registro->libros as $libro)
                    <a href="{{ route('libros.show', $libro->libroId) }}" class="block w-9 shrink-0 transition-transform duration-200 hover:-translate-y-1" title="{{ $libro->titulo }}">
                        <x-portada :libro="$libro" mini />
                        <span class="sr-only">{{ $libro->titulo }}</span>
                    </a>
                @empty
                    <p class="self-center pb-2 text-xs text-stone-600">Todavía sin libros.</p>
                @endforelse
                @if ($registro->libros_count > $registro->libros->count())
                    <span class="self-center pb-2 pl-1 text-xs font-semibold tabular-nums text-stone-600">+{{ $registro->libros_count - $registro->libros->count() }}</span>
                @endif
            </div>

            <div class="mt-auto flex items-center justify-between gap-2">
                <span class="text-sm font-semibold tabular-nums">{{ $registro->libros_count }} {{ $registro->libros_count === 1 ? 'libro' : 'libros' }}</span>
                @include('catalogos._acciones')
            </div>
        </li>
    @endforeach
</ul>
