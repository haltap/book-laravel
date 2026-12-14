<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="@yield('clase-html')">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-iconos-navegador />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    {{-- Claro por defecto; el oscuro solo si la persona lo eligió. Se aplica antes del primer pintado. --}}
    <script>(function(){try{if(localStorage.getItem('book-tema')==='dark'){document.documentElement.classList.add('dark');}}catch(e){}})();</script>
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
                ['ruta' => 'seguimientos.index', 'icono' => 'heart', 'patron' => 'seguimientos.*', 'texto' => 'Favoritos y deseados'],
            ];
        @endphp
        @php
            $catalogos = ['libros' => ['Libros', 'book-open'], 'categorias' => ['Categorías', 'folder'], 'etiquetas' => ['Etiquetas', 'tag'], 'autores' => ['Autores', 'pencil-square'], 'clientes' => ['Clientes', 'users'], 'proveedores' => ['Proveedores', 'building-storefront']];
            $enCatalogos = collect(array_keys($catalogos))->contains(fn ($c) => request()->routeIs("{$c}.*"));
        @endphp
        <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur print:hidden" data-cabecera>
            <div class="mx-auto flex max-w-[105rem] items-center gap-3 px-4 py-2.5">
                <a href="{{ route('inicio') }}" class="shrink-0 whitespace-nowrap font-display text-2xl font-bold text-tinta"><img src="{{ asset('img/logo.png') }}" alt="" width="32" height="32" class="mr-2 inline-block size-8 rounded-lg align-[-0.35rem]"><span aria-hidden="true">B<span class="text-tierra">.</span>O<span class="text-tierra">.</span>O<span class="text-tierra">.</span>K<span class="text-tierra">.</span></span><span class="sr-only">{{ config('app.name') }}</span></a>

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
                    <span class="hidden max-w-[9rem] truncate text-stone-600 min-[1700px]:inline" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</span>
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
            $resumen = \App\Support\ResumenNavegacion::de($usuario);
            $secciones = [['tienda.index', 'tienda.*', 'Catálogo', 'book-open', 0, '']];
            // Sus secciones aparecen cuando confirma el correo; antes solo el catálogo.
            if ($usuario?->hasVerifiedEmail()) {
                $secciones[] = ['estanteria.biblioteca', ['estanteria.biblioteca', 'estanteria.titulo'], 'Biblioteca', 'building-library', 0, ''];
                $secciones[] = ['pedidos.index', 'pedidos.*', 'Pedidos', 'clipboard-document-list', $resumen['porPagar'], 'por pagar'];
                $secciones[] = ['estanteria.index', ['estanteria.index', 'estanteria.factura'], 'Estantería', 'bookmark', 0, ''];
            }
        @endphp
        <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur print:hidden" data-cabecera>
            <div class="mx-auto flex {{ request()->routeIs('tienda.index') ? 'max-w-[92rem]' : 'max-w-6xl' }} items-center gap-2 px-3 py-2 sm:gap-3 sm:px-4">
                <a href="{{ route('tienda.index') }}" class="shrink-0 whitespace-nowrap py-1 font-display text-xl sm:text-2xl font-bold text-tinta md:mr-4"><img src="{{ asset('img/logo.png') }}" alt="" width="32" height="32" class="mr-1.5 inline-block size-7 sm:mr-2 sm:size-8 rounded-lg align-[-0.35rem]"><span aria-hidden="true">B<span class="text-tierra">.</span>O<span class="text-tierra">.</span>O<span class="text-tierra">.</span>K<span class="text-tierra">.</span></span><span class="sr-only">{{ config('app.name') }}</span></a>

                <nav id="menu-principal" aria-label="Tienda" class="nav-cliente" data-menu-panel>
                    @foreach ($secciones as [$ruta, $patron, $texto, $icono, $cuenta, $cuentaTexto])
                        <a href="{{ route($ruta) }}" @if (request()->routeIs(...(array) $patron)) aria-current="page" @endif class="enlace-nav">
                            <x-dynamic-component :component="'heroicon-o-'.$icono" class="size-5" aria-hidden="true" />{{ $texto }}
                            @if ($cuenta > 0)<span class="contador-nav contador-nav-aviso">{{ $cuenta }}<span class="sr-only"> {{ $cuentaTexto }}</span></span>@endif
                        </a>
                    @endforeach
                    @auth
                        {{-- Solo en el panel móvil: las acciones de cuenta caben mejor aquí que en la barra. --}}
                        <div class="nav-cliente-extra">
                            <a href="{{ route('perfil.edit') }}" @if (request()->routeIs('perfil.edit')) aria-current="page" @endif class="enlace-nav"><x-heroicon-o-user-circle class="size-5" aria-hidden="true" />Mi cuenta</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="enlace-nav w-full"><x-heroicon-o-arrow-right-start-on-rectangle class="size-5" aria-hidden="true" />Cerrar sesión</button></form>
                        </div>
                    @endauth
                </nav>

                <div class="ml-auto flex items-center gap-0 sm:gap-1">
                    <x-selector-tema />
                    @auth
                        @foreach ([['favoritos', 'heart', 'Favoritos'], ['deseados', 'bell', 'Lista de deseados']] as [$clave, $icono, $rotulo])
                            <a href="{{ route('estanteria.index') }}#t-{{ $clave }}" class="boton-icono relative" title="{{ $rotulo }}" aria-label="{{ $rotulo }}{{ $resumen[$clave] ? ': '.$resumen[$clave] : '' }}">
                                <x-dynamic-component :component="'heroicon-o-'.$icono" class="size-6" aria-hidden="true" />
                                <span data-contador="{{ $clave }}" class="contador-nav absolute -right-0.5 -top-0.5" aria-hidden="true" @if ($resumen[$clave] === 0) hidden @endif>{{ $resumen[$clave] }}</span>
                            </a>
                        @endforeach
                        <a href="{{ route('perfil.edit') }}" @if (request()->routeIs('perfil.edit')) aria-current="page" @endif class="boton-icono max-md:hidden" title="Mi cuenta" aria-label="Mi cuenta">
                            @if ($usuario->foto)
                                <img src="{{ route('perfil.foto') }}" alt="" width="32" height="32" class="size-8 shrink-0 rounded-full object-cover ring-2 ring-bosque-300">
                            @else
                                <x-heroicon-o-user-circle class="size-6" aria-hidden="true" />
                            @endif
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="boton-icono" title="Iniciar sesión" aria-label="Iniciar sesión"><x-heroicon-o-user-circle class="size-6" aria-hidden="true" /></a>
                    @endauth

                    @unless (request()->routeIs('login', 'registro', 'password.*'))
                    <a href="{{ $usuario ? route('carrito.index') : route('login') }}" data-abrir-carrito aria-haspopup="dialog" class="boton-icono relative" title="Carrito de compras">
                        <x-heroicon-o-shopping-bag class="size-6" aria-hidden="true" />
                        <span class="sr-only">Abrir carrito, artículos:</span>
                        <span data-carrito-badge @if ($enCarrito === 0) hidden @endif class="contador-nav absolute -right-0.5 -top-0.5">{{ $enCarrito }}</span>
                    </a>
                    @endunless

                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="max-md:hidden">
                            @csrf
                            <button type="submit" class="boton-icono" title="Cerrar sesión" aria-label="Cerrar sesión"><x-heroicon-o-arrow-right-start-on-rectangle class="size-6" aria-hidden="true" /></button>
                        </form>
                        <button type="button" class="boton-icono md:hidden" data-menu-boton aria-expanded="false" aria-controls="menu-principal" title="Menú">
                            <x-heroicon-o-bars-3 class="size-6" data-icono-abrir aria-hidden="true" />
                            <x-heroicon-o-x-mark class="size-6" data-icono-cerrar hidden aria-hidden="true" />
                            <span class="sr-only">Abrir o cerrar el menú</span>
                        </button>
                    @else
                        <a href="{{ route('registro') }}" class="boton-primario ml-1">Registrarse</a>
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

    <main id="contenido" class="mx-auto {{ auth()->user()?->esAdmin() ? 'max-w-7xl' : (request()->routeIs('tienda.index') ? 'max-w-[92rem]' : 'max-w-6xl') }} px-4 py-8 sm:px-6">
        @if (session('status'))
            <x-aviso tipo="exito" class="mb-6">{{ session('status') }}</x-aviso>
        @endif

        @if ($errors->has('estado'))
            <x-aviso tipo="error" class="mb-6">{{ $errors->first('estado') }}</x-aviso>
        @endif

        @yield('content')
    </main>
    <p data-guardar-aviso role="status" aria-live="polite" class="aviso-flotante" hidden></p>
    <x-modal-confirmacion />
</body>
</html>
