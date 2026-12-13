@extends('layouts.app')

@section('title', $libro->titulo)

@php
    $licenciaId = $digitales['propias']->get($libro->libroId);
    $pedido = $digitales['enCurso']->get($libro->libroId);
    $enCarrito = array_key_exists("{$libro->libroId}-DIGITAL", session('carrito', []));
    $opciones = array_filter([
        'FISICA' => $libro->formato->permiteFisico && $libro->existenciasFisicas > 0 ? 'Agregar libro físico' : null,
        'DIGITAL' => $libro->formato->permiteDigital && ! $licenciaId && ! $pedido && ! $enCarrito ? 'Agregar versión digital' : null,
    ]);
    $comprador = auth()->user() && ! auth()->user()->esAdmin() && auth()->user()->hasVerifiedEmail();
    $agotado = $libro->formato->permiteFisico && ! $libro->formato->permiteDigital && $libro->existenciasFisicas === 0;
@endphp

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('tienda') }}" class="inline-flex min-h-10 items-center gap-1 hover:underline"><x-heroicon-o-arrow-left class="size-4" aria-hidden="true" />Volver al catálogo</a></nav>

    @error('carrito')<x-aviso tipo="error" class="mt-3">{{ $message }}</x-aviso>@enderror

    {{-- Cabecera: portada enmarcada sobre su propia imagen muy difuminada (claro y oscuro) + datos principales --}}
    <article class="mt-3 grid gap-6 lg:grid-cols-[22rem_1fr] lg:gap-10">
        <div class="group relative self-start pb-2 lg:sticky lg:top-4">
            <div class="portada-ambiente absolute inset-x-0 top-0 bottom-14 overflow-hidden rounded-3xl ring-1 ring-black/10 dark:ring-white/10" @if ($color = \App\Support\ColorPortada::de($libro)) style="--ambiente: {{ $color }}" data-color-portada="{{ $color }}" @endif aria-hidden="true">
                @if ($libro->rutaPortada)
                    <img src="{{ route('portadas.show', ['libro' => $libro->libroId, 'm' => 1, 'v' => $libro->fechaActualizacion?->timestamp]) }}" alt=""
                         class="size-full scale-125 object-cover opacity-60 blur-3xl saturate-[1.8] dark:opacity-70 dark:brightness-75">
                @endif
            </div>
            <div class="relative mx-auto mt-10 w-48 overflow-hidden rounded-md border-2 border-white shadow-[0_22px_40px_-14px_rgba(31,58,38,.65)] ring-1 ring-tinta/70 sm:w-52"><x-portada :libro="$libro" detalle class="!rounded-none !shadow-none" /></div>
        </div>

        <div class="min-w-0">
            @php
                $otraEdicion = $libro->admiteVinculo() && $libro->edicionVinculada?->admiteVinculo() ? $libro->edicionVinculada : null;
            @endphp
            @if ($otraEdicion)
                {{-- Impresa ↔ digital: solo aparece cuando el libro tiene las dos ediciones vinculadas. --}}
                <nav aria-label="Edición del libro" data-edicion class="mb-3 inline-flex rounded-full border-2 border-bosque-700 bg-white p-0.5 text-sm font-semibold">
                    @foreach (collect([$libro, $otraEdicion])->sortBy(fn ($l) => $l->formato->permiteFisico ? 0 : 1) as $edicion)
                        @php $actual = $edicion->is($libro); @endphp
                        <a href="{{ route('tienda.show', $edicion->libroId) }}" @if ($actual) aria-current="true" @endif
                           @class(['inline-flex items-center gap-1.5 rounded-full px-4 py-1.5', 'bg-bosque-700 text-white' => $actual, 'text-stone-600 hover:bg-bosque-100' => ! $actual])>
                            @if ($edicion->formato->permiteFisico)
                                <x-heroicon-o-book-open class="size-4" aria-hidden="true" />Físico
                            @else
                                <x-heroicon-o-device-tablet class="size-4" aria-hidden="true" />Digital
                            @endif
                            <span class="font-normal opacity-80">· L {{ number_format($edicion->precioVenta, 2) }}</span>
                        </a>
                    @endforeach
                </nav>
            @endif
            <h1 class="text-3xl font-semibold leading-tight sm:text-4xl">{{ $libro->titulo }}</h1>
            <p class="mt-1 text-lg font-semibold text-stone-600">
                @foreach ($libro->autores as $autor){{ $autor->nombreCompleto }}@if (! $loop->last), @endif @endforeach
            </p>

            <ul class="mt-3 flex flex-wrap gap-2 text-sm" aria-label="Etiquetas del libro">
                <li class="insignia border border-bosque-300 bg-bosque-100 text-bosque-900"><x-heroicon-o-tag class="size-3.5" aria-hidden="true" />{{ $libro->categoria->nombre }}</li>
                <li class="insignia border border-bosque-300 bg-white text-bosque-900">{{ $libro->formato->nombre }}</li>
                @foreach ($libro->listaEtiquetas() as $etiqueta)<li class="insignia border border-stone-300 bg-white text-stone-800">{{ $etiqueta }}</li>@endforeach
                @if ($libro->saga)<li class="insignia border border-tierra bg-[#F3E9DF] text-tierra-oscura"><x-heroicon-o-rectangle-stack class="size-3.5" aria-hidden="true" />Tomo {{ $libro->numeroTomo }} · {{ $libro->saga }}</li>@endif
            </ul>

            @if ($libro->clasificacionEdad !== null)
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <span class="rounded-md bg-tinta px-3 py-1 text-sm font-extrabold uppercase tracking-wide text-white">{{ \App\Models\Libro::CLASIFICACIONES[$libro->clasificacionEdad] }}</span>
                    <details class="relative text-sm">
                        <summary class="inline-flex min-h-8 items-center gap-1 text-bosque-700 underline">Acerca de la clasificación <x-heroicon-o-question-mark-circle class="size-4" aria-hidden="true" /></summary>
                        <div class="absolute left-0 z-10 mt-2 w-72 rounded-lg border border-bosque-300 bg-white p-3 text-xs leading-relaxed text-stone-700 shadow-lg">
                            La clasificación orienta sobre la edad recomendada según el contenido (violencia, lenguaje o temas sensibles). La define la tienda a partir de la edición y es solo una guía para madres, padres y lectores.
                        </div>
                    </details>
                </div>
            @endif

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <span @class(['inline-flex items-center gap-1.5 rounded-md px-3 py-1 text-sm font-bold uppercase tracking-wide', 'bg-bosque-700 text-white' => ! $agotado, 'bg-red-800 text-white' => $agotado])>
                    <x-dynamic-component :component="$agotado ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle'" class="size-4" aria-hidden="true" />{{ $agotado ? 'Agotado' : ($libro->formato->permiteFisico && $libro->existenciasFisicas > 0 ? 'Disponible' : 'Edición digital') }}
                </span>
                <span class="text-sm text-stone-600">ISBN {{ $libro->isbn }}@if ($libro->paginas) · {{ $libro->paginas }} páginas @endif · {{ $libro->textoExistencias }}</span>
            </div>

            <p class="mt-4 text-3xl font-semibold tabular-nums text-tierra-oscura">L {{ number_format($libro->precioVenta, 2) }}</p>
            <p class="text-xs text-stone-600">El ISV se calcula en la factura.</p>

            @if (auth()->user()?->esAdmin())
                <p class="mt-4 text-sm text-stone-600">Está en una cuenta del personal: las compras se hacen con una cuenta de cliente.</p>
            @else
                @if ($licenciaId)
                    <div class="mt-4 flex flex-wrap items-center gap-3 rounded-lg border border-bosque-300 bg-bosque-100 p-3">
                        <p class="flex items-center gap-2 font-semibold text-bosque-800"><x-heroicon-o-check-circle class="size-5" aria-hidden="true" />Ya en su biblioteca</p>
                        <a href="{{ route('estanteria.titulo', $licenciaId) }}" class="boton-primario"><x-heroicon-o-book-open class="size-5" aria-hidden="true" />Leer ahora</a>
                    </div>
                @elseif ($pedido)
                    <p class="mt-4 rounded-lg bg-bosque-100 p-3 text-sm">Ya pidió la edición digital (pedido {{ $pedido->numeroOrden }}). Se activará al registrar el pago.</p>
                @elseif ($enCarrito)
                    <p class="mt-4 rounded-lg bg-bosque-100 p-3 text-sm">La edición digital ya está en su <a href="{{ route('carrito.index') }}" class="underline">carrito</a>.</p>
                @elseif ($libro->formato->permiteDigital)
                    <p class="mt-4 text-sm font-semibold text-tierra-oscura">Edición digital · 1 licencia por cliente</p>
                @endif

                <div class="mt-4 flex flex-wrap items-end gap-3">
                    @forelse ($opciones as $modalidad => $texto)
                        {{-- Sin sesión, el servidor pide iniciarla y luego regresa a este libro. --}}
                        <form method="POST" action="{{ route('carrito.agregar') }}" @if ($comprador) data-carrito @endif class="flex items-end gap-2">
                            @csrf
                            <input type="hidden" name="libroId" value="{{ $libro->libroId }}">
                            <input type="hidden" name="modalidad" value="{{ $modalidad }}">
                            @if ($modalidad === 'FISICA')
                                <div>
                                    <label for="cantidad" class="etiqueta">Cantidad</label>
                                    <input id="cantidad" name="cantidad" type="number" min="1" max="{{ min(99, $libro->existenciasFisicas) }}" value="1" class="campo w-20">
                                </div>
                            @endif
                            <button type="submit" class="{{ $loop->first ? 'boton-primario' : 'boton-secundario' }}"><x-heroicon-o-shopping-bag class="size-5" aria-hidden="true" />{{ $texto }}</button>
                        </form>
                    @empty
                        @if (! $libro->formato->permiteDigital)
                            <p class="text-sm text-stone-600">Este libro está agotado.</p>
                        @endif
                    @endforelse
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('estanteria.guardar') }}">
                        @csrf
                        <input type="hidden" name="libroId" value="{{ $libro->libroId }}">
                        <input type="hidden" name="tipo" value="FAVORITO">
                        <button type="submit" class="boton-secundario"><x-heroicon-o-heart class="size-5" aria-hidden="true" />Guardar en favoritos</button>
                    </form>
                    @if ($libro->formato->permiteFisico && $libro->existenciasFisicas === 0)
                        <form method="POST" action="{{ route('estanteria.guardar') }}">
                            @csrf
                            <input type="hidden" name="libroId" value="{{ $libro->libroId }}">
                            <input type="hidden" name="tipo" value="EN_ESPERA">
                            <button type="submit" class="boton-secundario"><x-heroicon-o-bell class="size-5" aria-hidden="true" />Avisarme cuando haya existencias</button>
                        </form>
                    @endif
                </div>
                @error('tipo')<p role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                @error('libroId')<p role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                @error('cantidad')<p role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                @guest
                    <p class="mt-2 text-xs text-stone-600">Para comprar necesita <a href="{{ route('login') }}" class="underline">iniciar sesión</a> o <a href="{{ route('registro') }}" class="underline">registrarse</a>.</p>
                @endguest
            @endif

            <dl class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ([
                    ['Editorial', $libro->editorial ?: '—', 'building-library'],
                    ['Año', $libro->anioPublicacion ?: '—', 'calendar-days'],
                    ['Páginas', $libro->paginas ?: '—', 'document-text'],
                    ['Formato', $libro->formato->nombre, 'book-open'],
                ] as [$rotulo, $valor, $icono])
                    <div class="rounded-xl border border-bosque-300 bg-bosque-50 p-3">
                        <dt class="flex items-center gap-1.5 text-xs font-medium uppercase tracking-wide text-bosque-800"><x-dynamic-component :component="'heroicon-o-'.$icono" class="size-4 text-bosque-500" aria-hidden="true" />{{ $rotulo }}</dt>
                        <dd class="mt-1 font-semibold text-tinta">{{ $valor }}</dd>
                    </div>
                @endforeach
            </dl>

            <ul class="mt-4 grid gap-2 text-sm text-stone-800 sm:grid-cols-2">
                @if ($libro->formato->permiteFisico)
                    <li class="flex items-start gap-2"><x-heroicon-o-truck class="mt-0.5 size-5 shrink-0 text-bosque-500" aria-hidden="true" />Envío a la dirección que indique al finalizar el pedido.</li>
                    <li class="flex items-start gap-2"><x-heroicon-o-archive-box class="mt-0.5 size-5 shrink-0 text-bosque-500" aria-hidden="true" />Existencias actualizadas al instante con cada compra.</li>
                @endif
                @if ($libro->formato->permiteDigital)
                    <li class="flex items-start gap-2"><x-heroicon-o-device-tablet class="mt-0.5 size-5 shrink-0 text-bosque-500" aria-hidden="true" />Lectura en línea protegida desde su biblioteca.</li>
                    <li class="flex items-start gap-2"><x-heroicon-o-bookmark class="mt-0.5 size-5 shrink-0 text-bosque-500" aria-hidden="true" />Retome la lectura donde la dejó, en cualquier dispositivo.</li>
                @endif
                <li class="flex items-start gap-2"><x-heroicon-o-shield-check class="mt-0.5 size-5 shrink-0 text-bosque-500" aria-hidden="true" />Pago de prueba seguro: no se guarda su tarjeta.</li>
            </ul>
        </div>
    </article>

    {{-- Resumen --}}
    <section class="mt-8" aria-labelledby="t-resumen">
        <h2 id="t-resumen" class="flex items-center gap-2 text-2xl font-semibold"><x-heroicon-o-document-magnifying-glass class="size-7 text-bosque-500" aria-hidden="true" />Resumen</h2>
        <div class="mt-3 grid gap-5 lg:grid-cols-[1fr_20rem]">
            <p class="max-w-prose whitespace-pre-line leading-relaxed text-stone-800">{{ $libro->sinopsis ?: 'Este libro todavía no tiene una sinopsis.' }}</p>
            <dl class="grid h-fit gap-2 rounded-xl border-l-4 border-tierra bg-[#F3E9DF] p-4 text-sm dark:bg-[#4A4242] dark:text-[#E4D5B7]">
                <div><dt class="text-xs uppercase tracking-wide text-tierra-oscura dark:text-[#E8C877]">Autor(es)</dt><dd class="font-medium">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</dd></div>
                @if ($libro->editorial)<div><dt class="text-xs uppercase tracking-wide text-tierra-oscura">Editorial</dt><dd class="font-medium">{{ $libro->editorial }}</dd></div>@endif
                @if ($libro->anioPublicacion)<div><dt class="text-xs uppercase tracking-wide text-tierra-oscura">Año</dt><dd class="font-medium">{{ $libro->anioPublicacion }}</dd></div>@endif
                <div><dt class="text-xs uppercase tracking-wide text-tierra-oscura">Formato</dt><dd class="font-medium">{{ $libro->formato->nombre }}</dd></div>
            </dl>
        </div>
    </section>

    {{-- Saga: los demás tomos (o aviso de obra única) --}}
    @if ($libro->saga)
    <section id="saga" class="mt-8 scroll-mt-24 rounded-2xl bg-bosque-50 p-4 sm:p-6" aria-labelledby="t-saga">
        @if ($tomos->count() > 1)
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="t-saga" class="flex items-center gap-2 text-2xl font-semibold"><x-heroicon-o-rectangle-stack class="size-7 text-bosque-500" aria-hidden="true" />Saga «{{ $libro->saga }}»</h2>
                <nav aria-label="Orden de los tomos" class="inline-flex rounded-full border-2 border-bosque-700 bg-white p-0.5 text-sm font-semibold">
                    @foreach (['inicio' => 'Desde el principio', 'final' => 'Desde el final'] as $clave => $texto)
                        <a href="{{ route('tienda.show', ['libro' => $libro->libroId, 'orden' => $clave]) }}#saga" @if ($ordenTomos === $clave) aria-current="true" @endif
                           @class(['rounded-full px-4 py-1.5', 'bg-bosque-700 text-white' => $ordenTomos === $clave, 'text-stone-600 hover:bg-bosque-100' => $ordenTomos !== $clave])>{{ $texto }}</a>
                    @endforeach
                </nav>
            </div>
            <p class="mt-2 text-sm text-stone-600">{{ $tomos->count() }} {{ $tomos->count() === 1 ? 'tomo' : 'tomos' }} · estás viendo el tomo {{ $libro->numeroTomo }}.</p>
            @php
                // Con más de 5 tomos solo se ven los primeros; el resto se despliega con «Mostrar más».
                $visibles = 5;
                $recortar = $tomos->count() > $visibles;
                $abierta = $recortar && $tomos->search(fn ($t) => $t->libroId === $libro->libroId) >= $visibles; // el tomo actual nunca queda oculto
            @endphp
            <ul id="lista-tomos" class="mt-4 grid gap-3">
                @foreach ($tomos as $tomo)
                    @php $actual = $tomo->libroId === $libro->libroId; $extra = $recortar && $loop->index >= $visibles; @endphp
                    <li @if ($extra && ! $abierta) hidden @endif @if ($extra) data-tomo-extra @endif @class(['flex items-center gap-4 rounded-xl border bg-white p-3 transition-colors hover:bg-bosque-100', 'border-bosque-300 ring-2 ring-bosque-300' => $actual, 'border-stone-200' => ! $actual])>
                        <a href="{{ route('tienda.show', $tomo->libroId) }}" tabindex="-1" aria-hidden="true" class="block w-16 shrink-0"><x-portada :libro="$tomo" mini /></a>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-tierra-oscura">Tomo {{ $tomo->numeroTomo }}@if ($actual) <span class="ml-1 rounded bg-bosque-300 px-1.5 py-0.5 text-xs text-bosque-950">Estás aquí</span>@endif</p>
                            <p class="font-semibold leading-snug"><a href="{{ route('tienda.show', $tomo->libroId) }}" class="hover:underline" @if ($actual) aria-current="page" @endif>{{ $tomo->titulo }}</a></p>
                            <p class="truncate text-sm text-stone-600">{{ $tomo->autores->pluck('nombreCompleto')->join(', ') }} · {{ $tomo->formato->nombre }} · L {{ number_format($tomo->precioVenta, 2) }}</p>
                        </div>
                        @unless ($actual)
                            <a href="{{ route('tienda.show', $tomo->libroId) }}" class="grid size-10 shrink-0 place-items-center rounded-lg bg-bosque-700 text-white transition-colors hover:bg-bosque-500 focus-visible:outline-offset-2"><x-heroicon-o-arrow-right class="size-5" aria-hidden="true" /><span class="sr-only">Ver el tomo {{ $tomo->numeroTomo }}: {{ $tomo->titulo }}</span></a>
                        @endunless
                    </li>
                @endforeach
            </ul>
            @if ($recortar)
                <div class="mt-3 flex justify-center">
                    <button type="button" data-mostrar-mas="lista-tomos" data-resto="{{ $tomos->count() - $visibles }}" aria-expanded="{{ $abierta ? 'true' : 'false' }}" aria-controls="lista-tomos"
                            class="boton-secundario">
                        <span data-mas-texto>{{ $abierta ? 'Mostrar menos' : 'Mostrar más ('.($tomos->count() - $visibles).')' }}</span>
                        <x-heroicon-m-chevron-down class="size-4 transition-transform {{ $abierta ? 'rotate-180' : '' }}" data-mas-icono aria-hidden="true" />
                    </button>
                    <p class="sr-only" role="status" aria-live="polite" data-mas-aviso></p>
                </div>
            @endif
        @else
            <h2 id="t-saga" class="flex items-center gap-2 text-lg font-semibold"><x-heroicon-o-rectangle-stack class="size-6 text-bosque-500" aria-hidden="true" />{{ $libro->saga ? 'Saga «'.$libro->saga.'»' : 'Obra única' }}</h2>
            <p class="mt-1 text-sm text-stone-700">{{ $libro->saga ? 'Es el único tomo de esta saga por ahora.' : 'Este libro no forma parte de una saga: se lee de forma independiente.' }}</p>
        @endif
    </section>
    @endif

    {{-- Libros recomendados --}}
    @if ($recomendados->isNotEmpty())
        <section class="mt-8" aria-labelledby="t-rec">
            <h2 id="t-rec" class="text-2xl font-semibold">Libros recomendados</h2>
            <ul class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($recomendados as $rec)
                    <li class="group relative flex gap-3 rounded-xl border border-stone-200 bg-white p-2.5 transition-colors hover:bg-bosque-50">
                        <div class="w-20 shrink-0"><x-portada :libro="$rec" mini /></div>
                        <div class="flex min-w-0 flex-1 flex-col">
                            <h3 class="line-clamp-2 text-base font-semibold leading-snug"><a href="{{ route('tienda.show', $rec->libroId) }}" class="after:absolute after:inset-0 hover:underline">{{ $rec->titulo }}</a></h3>
                            <p class="truncate text-sm text-stone-600">{{ $rec->autores->pluck('nombreCompleto')->join(', ') }}</p>
                            <p class="mt-auto pt-2 text-sm font-semibold tabular-nums text-tierra-oscura">L {{ number_format($rec->precioVenta, 2) }} <span class="font-normal text-stone-600">· {{ $rec->formato->nombre }}</span></p>
                        </div>
                        <span aria-hidden="true" class="grid size-9 shrink-0 place-self-end place-items-center rounded-lg bg-bosque-700 text-white transition-colors group-hover:bg-bosque-500"><x-heroicon-o-arrow-right class="size-5" /></span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
