@extends('layouts.app')

@section('title', 'Mi cuenta')

@section('content')
    <div class="mx-auto max-w-7xl">
        <header class="text-center">
            <h1 class="text-3xl font-semibold">Mi cuenta</h1>
            <p class="mt-1 text-sm text-stone-600">Actualice sus datos de envío, su imagen y su contraseña.</p>
        </header>

        <div class="mt-6 grid gap-6 lg:grid-cols-2 xl:grid-cols-[18rem_minmax(0,1fr)_minmax(0,1fr)]">
            {{-- Resumen: llena el ancho con lo que el cliente suele venir a buscar. --}}
            <aside class="grid content-start gap-6 md:grid-cols-2 lg:col-span-2 xl:col-span-1 xl:flex xl:flex-col xl:gap-4" aria-label="Resumen de su cuenta">
                <section class="tarjeta p-5" aria-labelledby="t-actividad">
                    <h2 id="t-actividad" class="text-lg font-semibold">Su actividad</h2>
                    <ul class="mt-3 grid grid-cols-2 gap-3">
                        @foreach ([
                            ['En su biblioteca', $totales['libros'], 'book-open', route('estanteria.biblioteca')],
                            ['Pedidos', $totales['pedidos'], 'shopping-bag', route('pedidos.index')],
                            ['Facturas', $totales['facturas'], 'document-text', route('estanteria.index')],
                            ['Guardados', $totales['guardados'], 'heart', route('estanteria.index')],
                        ] as [$texto, $total, $icono, $url])
                            <li>
                                <a href="{{ $url }}" class="grid h-full grid-cols-[auto_1fr] content-center items-center gap-x-2 rounded-xl border border-bosque-200 px-3 py-2 hover:bg-bosque-50">
                                    <x-dynamic-component :component="'heroicon-o-'.$icono" class="size-5 text-bosque-700" aria-hidden="true" />
                                    <span class="text-2xl font-bold tabular-nums">{{ $total }}</span>
                                    <span class="col-span-2 text-xs text-stone-600">{{ $texto }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <dl class="mt-4 space-y-2 border-t border-bosque-200 pt-3 text-sm">
                        <div class="flex justify-between gap-3"><dt class="text-stone-600">Código de cliente</dt><dd class="font-semibold tabular-nums">{{ $cliente->codigo }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-stone-600">Cliente desde</dt><dd class="font-semibold">{{ $usuario->created_at?->translatedFormat('F Y') }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-stone-600">Correo</dt>
                            <dd class="flex items-center gap-1 font-semibold text-bosque-800"><x-heroicon-s-check-circle class="size-4" aria-hidden="true" />Confirmado</dd></div>
                    </dl>
                </section>

                <section class="tarjeta flex flex-1 flex-col p-5" aria-labelledby="t-lectura">
                    <h2 id="t-lectura" class="text-lg font-semibold">{{ $enLectura ? 'Continúe leyendo' : 'Su próxima lectura' }}</h2>
                    @if ($enLectura)
                        <div class="my-3 flex flex-1 items-center gap-3">
                            <x-portada :libro="$enLectura->libro" class="w-20 shrink-0" />
                            <div class="min-w-0 flex-1">
                                <p class="line-clamp-3 text-sm font-semibold leading-snug">{{ $enLectura->libro->titulo }}</p>
                                <x-avance-lectura :porcentaje="$enLectura->porcentajeAvance" class="mt-2" />
                            </div>
                        </div>
                        <a href="{{ route('estanteria.leer', $enLectura->licenciaLecturaId) }}" class="boton-primario w-full justify-center py-2.5">
                            <x-heroicon-o-book-open class="size-4" aria-hidden="true" />Seguir en la página {{ max(1, $enLectura->paginaActual) }}
                        </a>
                    @else
                        <div class="my-3 grid flex-1 place-items-center text-center text-sm text-stone-600">
                            <div>
                                <x-heroicon-o-sparkles class="mx-auto size-9 text-bosque-500" aria-hidden="true" />
                                <p class="mt-2">No tiene una lectura empezada. El catálogo lo espera.</p>
                            </div>
                        </div>
                        <a href="{{ route('tienda.index') }}" class="boton-secundario w-full justify-center py-2.5">Explorar el catálogo</a>
                    @endif
                </section>
            </aside>

            <form method="POST" action="{{ route('perfil.update') }}" enctype="multipart/form-data" class="tarjeta flex flex-col overflow-hidden" novalidate data-validar-cuenta aria-labelledby="t-datos">
                @csrf
                @method('PUT')

                {{-- Encabezado: imagen actual (o la vista previa de la nueva), nombre y correo. --}}
                <div data-campo data-avatar class="border-b border-bosque-200 bg-bosque-50 p-5 sm:p-6">
                    <div class="flex flex-col items-center gap-4 rounded-xl text-center sm:flex-row sm:text-left" data-zona>
                        <div class="grid size-24 shrink-0 place-items-center overflow-hidden rounded-full border-4 border-white bg-bosque-100 text-bosque-700 shadow-md ring-2 ring-bosque-300">
                            <img data-avatar-img alt="Vista previa de la nueva imagen" hidden class="size-full object-cover">
                            @if ($usuario->foto)
                                <img src="{{ route('perfil.foto') }}" alt="Su imagen de perfil actual" width="96" height="96" class="size-full object-cover" data-avatar-vacio>
                            @else
                                <x-heroicon-o-user class="size-12" data-avatar-vacio aria-hidden="true" />
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 id="t-datos" class="text-xl font-semibold">Mis datos</h2>
                            <p class="truncate text-sm text-stone-600">Usuario: <strong class="text-tinta">{{ $usuario->email }}</strong></p>
                            <div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start">
                                <button type="button" data-avatar-elegir class="boton-secundario"><x-heroicon-o-photo class="size-4" aria-hidden="true" /><span data-avatar-texto>Cambiar imagen</span></button>
                                <button type="button" data-avatar-quitar hidden class="boton-secundario"><x-heroicon-o-x-mark class="size-4" aria-hidden="true" />Descartar</button>
                            </div>
                        </div>
                    </div>
                    <p data-avatar-nombre class="mt-3 truncate text-center text-xs font-medium sm:text-left">Imagen actual. También puede arrastrar una nueva aquí.</p>
                    <p data-avatar-detalle class="text-center text-xs text-stone-600 sm:text-left">JPG, PNG o WebP · máximo 2 MB · se recorta en círculo</p>
                    <label for="foto" class="sr-only">Cambiar imagen de perfil</label>
                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" aria-describedby="foto-error" tabindex="-1">
                    <p id="foto-error" data-error class="mt-1 text-sm text-red-700" @unless ($errors->has('foto')) hidden @endunless>{{ $errors->first('foto') }}</p>
                </div>

                <div class="flex flex-1 flex-col gap-4 p-5 sm:p-6">
                    <x-campo-acceso name="name" label="Nombre completo" icono="user" autocomplete="name" max="150" :valor="old('name', $usuario->name)" />
                    <x-campo-acceso name="telefono" label="Teléfono" type="tel" icono="phone" autocomplete="tel" max="20" :requerido="false" :valor="old('telefono', $cliente->telefono)" ayuda="Para coordinar entregas." />
                    <x-campo-acceso name="direccionEnvio" label="Dirección de envío" icono="map-pin" autocomplete="street-address" max="255" :requerido="false" :valor="old('direccionEnvio', $cliente->direccionEnvio)" />
                    <button type="submit" class="boton-primario mt-auto w-full justify-center py-2.5"><x-heroicon-o-check class="size-4" aria-hidden="true" />Guardar datos</button>
                </div>
            </form>

            <form method="POST" action="{{ route('perfil.contrasena') }}" class="tarjeta flex flex-col overflow-hidden" novalidate data-validar-cuenta aria-labelledby="t-clave">
                @csrf
                @method('PUT')
                <div class="flex items-center gap-3 border-b border-bosque-200 bg-bosque-50 p-5 sm:p-6">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-bosque-100 text-bosque-800"><x-heroicon-o-shield-check class="size-6" aria-hidden="true" /></span>
                    <div>
                        <h2 id="t-clave" class="text-xl font-semibold">Cambiar contraseña</h2>
                        <p class="text-sm text-stone-600">Proteja su cuenta con una clave segura.</p>
                    </div>
                </div>

                <div class="flex flex-1 flex-col gap-4 p-5 sm:p-6">
                    <x-campo-acceso name="actual" label="Contraseña actual" type="password" icono="key" autocomplete="current-password" max="72" />
                    <x-campo-acceso name="password" label="Contraseña nueva" type="password" icono="lock-closed" autocomplete="new-password" max="72" />
                    <x-campo-acceso name="password_confirmation" label="Repita la nueva" type="password" icono="lock-closed" autocomplete="new-password" max="72" />

                    <ul data-requisitos class="grid gap-1 rounded-lg bg-bosque-50 p-3 text-xs sm:grid-cols-2" aria-label="Requisitos de la contraseña">
                        @foreach (['len' => 'Al menos 10 caracteres', 'may' => 'Una letra mayúscula', 'min' => 'Una letra minúscula', 'num' => 'Un número'] as $clave => $texto)
                            <li data-req="{{ $clave }}" class="flex items-center gap-1.5 text-stone-600 data-[ok]:font-medium data-[ok]:text-bosque-800">
                                <x-heroicon-o-minus-circle class="size-4" data-req-no aria-hidden="true" />
                                <x-heroicon-s-check-circle class="size-4" data-req-si hidden aria-hidden="true" />
                                {{ $texto }}
                            </li>
                        @endforeach
                    </ul>

                    <button type="submit" class="boton-secundario mt-auto w-full justify-center py-2.5"><x-heroicon-o-lock-closed class="size-4" aria-hidden="true" />Cambiar contraseña</button>
                </div>
            </form>
        </div>
    </div>
@endsection
