<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="@yield('clase-html')">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    {{-- Aplica el tema guardado (o el del sistema) antes del primer pintado: evita el destello blanco. --}}
    <script>(function(){try{var t=localStorage.getItem('book-tema');if(!t){t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}if(t==='dark'){document.documentElement.classList.add('dark');}}catch(e){}})();</script>
    <title>@yield('title', 'Inicio') · {{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-papel text-stone-900 antialiased">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-3 focus:top-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:shadow">Saltar al contenido</a>
    @if (auth()->user()?->esAdmin())
        @php
            $menu = [
                ['ruta' => 'ordenes.index', 'icono' => 'clipboard-document-list', 'patron' => 'ordenes.*', 'texto' => 'Órdenes de venta'],
                ['ruta' => 'facturas.index', 'icono' => 'document-text', 'patron' => 'facturas.*', 'texto' => 'Facturación'],
                ['ruta' => 'reportes.index', 'icono' => 'chart-bar', 'patron' => 'reportes.*', 'texto' => 'Reportes'],
                ['ruta' => 'reposiciones.index', 'icono' => 'truck', 'patron' => 'reposiciones.*', 'texto' => 'Reposición'],
                ['ruta' => 'licencias.index', 'icono' => 'key', 'patron' => 'licencias.*', 'texto' => 'Licencias'],
                ['ruta' => 'seguimientos.index', 'icono' => 'heart', 'patron' => 'seguimientos.*', 'texto' => 'Favoritos y espera'],
            ];
        @endphp
        @php
            $catalogos = ['libros' => ['Libros', 'book-open'], 'categorias' => ['Categorías', 'folder'], 'etiquetas' => ['Etiquetas', 'tag'], 'autores' => ['Autores', 'pencil-square'], 'clientes' => ['Clientes', 'users'], 'proveedores' => ['Proveedores', 'building-storefront']];
            $enCatalogos = collect(array_keys($catalogos))->contains(fn ($c) => request()->routeIs("{$c}.*"));
        @endphp
        <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur print:hidden" data-cabecera>
            <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-2.5">
                <a href="{{ route('inicio') }}" class="font-display text-2xl font-bold text-tinta"><span aria-hidden="true">B<span class="text-tierra">.</span>O<span class="text-tierra">.</span>O<span class="text-tierra">.</span>K<span class="text-tierra">.</span></span><span class="sr-only">{{ config('app.name') }}</span></a>

                <nav id="menu-principal" aria-label="Módulos" class="menu-principal" data-menu-panel>
                    @foreach ($menu as $item)
                        <a href="{{ route($item['ruta']) }}" @class(['menu-enlace', 'menu-enlace-activo' => request()->routeIs($item['patron'])]) @if (request()->routeIs($item['patron'])) aria-current="page" @endif>
                            <x-dynamic-component :component="'heroicon-o-'.$item['icono']" class="size-4" aria-hidden="true" />{{ $item['texto'] }}
                        </a>
                    @endforeach

                    <details class="menu-desplegable" data-desplegable @if ($enCatalogos) data-activo @endif>
                        <summary @class(['menu-enlace', 'menu-enlace-activo' => $enCatalogos])>
                            <x-heroicon-o-squares-2x2 class="size-4" aria-hidden="true" />Catálogos<x-heroicon-m-chevron-down class="size-4 transition-transform" aria-hidden="true" />
                        </summary>
                        <div class="menu-desplegable-panel" role="group" aria-label="Catálogos">
                            @foreach ($catalogos as $clave => [$texto, $icono])
                                <a href="{{ route("{$clave}.index") }}" @class(['menu-enlace', 'menu-enlace-activo' => request()->routeIs("{$clave}.*")]) @if (request()->routeIs("{$clave}.*")) aria-current="page" @endif>
                                    <x-dynamic-component :component="'heroicon-o-'.$icono" class="size-4" aria-hidden="true" />{{ $texto }}
                                </a>
                            @endforeach
                        </div>
                    </details>
                    <div class="menu-movil-extra">
                        <a href="{{ route('tienda.index') }}" class="menu-enlace"><x-heroicon-o-shopping-bag class="size-4" aria-hidden="true" />Ver tienda</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="menu-enlace w-full"><x-heroicon-o-arrow-right-on-rectangle class="size-4" aria-hidden="true" />Cerrar sesión ({{ auth()->user()->name }})</button></form>
                    </div>
                </nav>

                <div class="ml-auto flex items-center gap-2 text-sm">
                    <a href="{{ route('tienda.index') }}" class="boton-secundario hidden gap-1.5 whitespace-nowrap py-1.5 sm:inline-flex"><x-heroicon-o-shopping-bag class="size-4" aria-hidden="true" />Ver tienda</a>
                    <span class="hidden max-w-[9rem] truncate text-stone-600 2xl:inline" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</span>
                    <x-selector-tema />
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="boton-secundario whitespace-nowrap py-1.5">Cerrar sesión</button>
                    </form>
                    <button type="button" class="boton-icono xl:hidden" data-menu-boton aria-expanded="false" aria-controls="menu-principal">
                        <x-heroicon-o-bars-3 class="size-6" data-icono-abrir aria-hidden="true" />
                        <x-heroicon-o-x-mark class="size-6" data-icono-cerrar hidden aria-hidden="true" />
                        <span class="sr-only">Abrir o cerrar el menú</span>
                    </button>
                </div>
            </div>
        </header>
    @else
        @php
            $usuario = auth()->user();
            $enCarrito = $usuario ? app(\App\Services\CarritoService::class)->cantidad() : 0;
            $secciones = [['tienda.index', 'tienda.*', 'Catálogo', 'book-open']];
            if ($usuario) {
                $secciones[] = ['estanteria.biblioteca', ['estanteria.biblioteca', 'estanteria.titulo'], 'Biblioteca', 'building-library'];
                $secciones[] = ['pedidos.index', 'pedidos.*', 'Pedidos', 'clipboard-document-list'];
                $secciones[] = ['estanteria.index', ['estanteria.index', 'estanteria.factura'], 'Estantería', 'bookmark'];
            }
        @endphp
        <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur print:hidden">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-3 px-4 py-2">
                <a href="{{ route('tienda.index') }}" class="mr-auto py-1 font-display text-2xl font-bold text-tinta sm:mr-4"><span aria-hidden="true">B<span class="text-tierra">.</span>O<span class="text-tierra">.</span>O<span class="text-tierra">.</span>K<span class="text-tierra">.</span></span><span class="sr-only">{{ config('app.name') }}</span></a>

                {{-- En el teléfono las secciones bajan a su propia fila, deslizable. --}}
                <nav aria-label="Tienda" class="order-last -mx-1 flex w-full justify-between gap-1 overflow-x-auto p-1 text-xs [scrollbar-width:none] sm:order-none sm:justify-start sm:text-sm sm:mr-auto sm:w-auto">
                    @foreach ($secciones as [$ruta, $patron, $texto, $icono])
                        <a href="{{ route($ruta) }}" @if (request()->routeIs(...(array) $patron)) aria-current="page" @endif class="enlace-nav max-sm:flex-1 max-sm:flex-col max-sm:justify-center max-sm:gap-0.5 max-sm:px-1">
                            <x-dynamic-component :component="'heroicon-o-'.$icono" class="size-5" aria-hidden="true" />{{ $texto }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-1">
                    <x-selector-tema />
                    @auth
                        <a href="{{ route('perfil.edit') }}" @if (request()->routeIs('perfil.edit')) aria-current="page" @endif class="boton-icono aria-[current=page]:bg-bosque-100" title="Mi cuenta">
                            @if ($usuario->foto)
                                <img src="{{ route('perfil.foto') }}" alt="" class="size-7 rounded-full object-cover">
                            @else
                                <x-heroicon-o-user-circle class="size-6" aria-hidden="true" />
                            @endif
                            <span class="sr-only">Mi cuenta</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="boton-icono" title="Iniciar sesión"><x-heroicon-o-user-circle class="size-6" aria-hidden="true" /><span class="sr-only">Iniciar sesión</span></a>
                    @endauth

                    <a href="{{ $usuario ? route('carrito.index') : route('login') }}" data-abrir-carrito aria-haspopup="dialog" class="boton-icono relative" title="Carrito">
                        <x-heroicon-o-shopping-bag class="size-6" aria-hidden="true" />
                        <span class="sr-only">Abrir carrito, artículos:</span>
                        <span data-carrito-badge @if ($enCarrito === 0) hidden @endif class="absolute -right-0.5 -top-0.5 grid min-w-5 place-items-center rounded-full bg-bosque-300 px-1 text-xs font-bold text-tinta ring-2 ring-white">{{ $enCarrito }}</span>
                    </a>

                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="boton-icono" title="Cerrar sesión"><x-heroicon-o-arrow-right-start-on-rectangle class="size-6" aria-hidden="true" /><span class="sr-only">Cerrar sesión</span></button>
                        </form>
                    @else
                        <a href="{{ route('registro') }}" class="boton-primario">Registrarse</a>
                    @endauth
                </div>
            </div>
        </header>

        <dialog id="minicarrito" class="cajon" aria-labelledby="minicarrito-titulo">
            <div class="flex items-center justify-between bg-bosque-700 px-4 py-2 text-white">
                <h2 id="minicarrito-titulo" class="text-xl font-semibold text-white">Su carrito</h2>
                <button type="button" class="boton-icono text-white hover:bg-white/15 hover:text-white focus-visible:ring-white" data-cerrar-carrito><x-heroicon-o-x-mark class="size-6" aria-hidden="true" /><span class="sr-only">Cerrar carrito</span></button>
            </div>
            <p data-carrito-aviso role="status" hidden class="border-b border-stone-200 bg-papel px-4 py-2 text-sm"></p>
            <div class="flex min-h-0 flex-1 flex-col" data-carrito-cuerpo>@include('tienda._minicarrito')</div>
        </dialog>
    @endif

    <main id="contenido" class="mx-auto max-w-6xl px-4 py-8">
        @if (session('status'))
            <x-aviso tipo="exito" class="mb-6">{{ session('status') }}</x-aviso>
        @endif

        @if ($errors->has('estado'))
            <x-aviso tipo="error" class="mb-6">{{ $errors->first('estado') }}</x-aviso>
        @endif

        @yield('content')
    </main>
    <x-modal-confirmacion />
</body>
</html>
