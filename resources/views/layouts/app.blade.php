<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="@yield('clase-html')">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inicio') · {{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-papel text-stone-900 antialiased">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-3 focus:top-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:shadow">Saltar al contenido</a>
    @if (auth()->user()?->esAdmin())
        @php
            $menu = [
                ['ruta' => 'ordenes.index', 'patron' => 'ordenes.*', 'texto' => 'Órdenes de venta'],
                ['ruta' => 'facturas.index', 'patron' => 'facturas.*', 'texto' => 'Facturación'],
                ['ruta' => 'reposiciones.index', 'patron' => 'reposiciones.*', 'texto' => 'Reposición'],
                ['ruta' => 'licencias.index', 'patron' => 'licencias.*', 'texto' => 'Licencias'],
                ['ruta' => 'seguimientos.index', 'patron' => 'seguimientos.*', 'texto' => 'Favoritos y espera'],
            ];
        @endphp
        <header class="border-b border-stone-200 bg-white print:hidden">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
                <a href="{{ route('inicio') }}" class="font-display text-2xl font-bold text-tinta"><span aria-hidden="true">B<span class="text-coral">.</span>O<span class="text-coral">.</span>O<span class="text-coral">.</span>K<span class="text-coral">.</span></span><span class="sr-only">{{ config('app.name') }}</span></a>
                <div class="flex items-center gap-3 text-sm">
                    <span class="hidden text-stone-600 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="boton-secundario py-1.5">Cerrar sesión</button>
                    </form>
                </div>
                <nav aria-label="Módulos" class="-mx-1 flex w-full flex-wrap gap-1 text-sm">
                    @foreach ($menu as $item)
                        <a href="{{ route($item['ruta']) }}"
                           @class([
                               'whitespace-nowrap rounded-md px-3 py-1.5 font-medium',
                               'bg-amber-100 text-amber-900' => request()->routeIs($item['patron']),
                               'text-stone-700 hover:bg-stone-100' => ! request()->routeIs($item['patron']),
                           ])
                           @if (request()->routeIs($item['patron'])) aria-current="page" @endif>
                            {{ $item['texto'] }}
                        </a>
                    @endforeach
                    <a href="{{ route('tienda.index') }}" class="rounded-md px-2 py-1.5 text-stone-500 hover:bg-stone-100">Ver tienda</a>
                </nav>
                <nav aria-label="Catálogos" class="-mx-1 flex w-full flex-wrap items-center gap-1 border-t border-stone-100 pt-2 text-sm">
                    <span class="px-3 text-xs font-semibold uppercase tracking-wide text-stone-600">Catálogos</span>
                    @foreach (['libros' => 'Libros', 'categorias' => 'Categorías', 'autores' => 'Autores', 'clientes' => 'Clientes', 'proveedores' => 'Proveedores'] as $clave => $texto)
                        <a href="{{ route("{$clave}.index") }}" @if (request()->routeIs("{$clave}.*")) aria-current="page" @endif
                           class="rounded-md px-3 py-1.5 text-stone-700 hover:bg-stone-100 aria-[current=page]:bg-amber-100 aria-[current=page]:text-amber-900">{{ $texto }}</a>
                    @endforeach
                </nav>
            </div>
        </header>
    @else
        <header class="border-b border-stone-200 bg-white print:hidden">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
                <a href="{{ route('tienda.index') }}" class="font-display text-2xl font-bold text-tinta"><span aria-hidden="true">B<span class="text-coral">.</span>O<span class="text-coral">.</span>O<span class="text-coral">.</span>K<span class="text-coral">.</span></span><span class="sr-only">{{ config('app.name') }}</span></a>
                <nav aria-label="Tienda" class="flex flex-wrap items-center gap-2 text-sm">
                    <a href="{{ route('tienda.index') }}" @if (request()->routeIs('tienda.*')) aria-current="page" @endif class="rounded-lg px-3 py-2 font-medium text-stone-700 transition-colors hover:bg-amber-50 aria-[current=page]:bg-amber-100 aria-[current=page]:text-amber-900">Catálogo</a>
                    @auth
                        <a href="{{ route('carrito.index') }}" @if (request()->routeIs('carrito.*')) aria-current="page" @endif class="rounded-lg px-3 py-2 font-medium text-stone-700 transition-colors hover:bg-amber-50 aria-[current=page]:bg-amber-100 aria-[current=page]:text-amber-900">Carrito ({{ app(\App\Services\CarritoService::class)->cantidad() }})</a>
                        <a href="{{ route('pedidos.index') }}" @if (request()->routeIs('pedidos.*')) aria-current="page" @endif class="rounded-lg px-3 py-2 font-medium text-stone-700 transition-colors hover:bg-amber-50 aria-[current=page]:bg-amber-100 aria-[current=page]:text-amber-900">Mis pedidos</a>
                        <a href="{{ route('estanteria.index') }}" @if (request()->routeIs('estanteria.*')) aria-current="page" @endif class="rounded-lg px-3 py-2 font-medium text-stone-700 transition-colors hover:bg-amber-50 aria-[current=page]:bg-amber-100 aria-[current=page]:text-amber-900">Mi estantería</a>
                        @if (auth()->user()->foto)
                            <img src="{{ route('perfil.foto') }}" alt="" class="size-8 rounded-full object-cover">
                        @endif
                        <a href="{{ route('perfil.edit') }}" @if (request()->routeIs('perfil.edit')) aria-current="page" @endif class="rounded-lg px-3 py-2 font-medium text-stone-700 hover:bg-amber-50 aria-[current=page]:bg-amber-100 aria-[current=page]:text-amber-900">Mi cuenta</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="boton-secundario py-1.5">Cerrar sesión</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="boton-secundario py-1.5">Iniciar sesión</a>
                        <a href="{{ route('registro') }}" class="boton-primario py-1.5">Registrarse</a>
                    @endauth
                </nav>
            </div>
        </header>
    @endif

    <main id="contenido" class="mx-auto max-w-6xl px-4 py-8">
        @if (session('status'))
            <div role="status" class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('estado'))
            <div role="alert" class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ $errors->first('estado') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
