<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="@yield('clase-html')">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inicio') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-900 antialiased">
    @auth
        @php
            $menu = [
                ['ruta' => 'ordenes.index', 'patron' => 'ordenes.*', 'texto' => 'Órdenes de venta'],
                ['ruta' => 'facturas.index', 'patron' => 'facturas.*', 'texto' => 'Facturación'],
                ['ruta' => 'reposiciones.index', 'patron' => 'reposiciones.*', 'texto' => 'Reposición'],
                ['ruta' => 'licencias.index', 'patron' => 'licencias.*', 'texto' => 'Licencias'],
                ['ruta' => 'seguimientos.index', 'patron' => 'seguimientos.*', 'texto' => 'Favoritos y espera'],
            ];
        @endphp
        <header class="border-b border-stone-200 bg-white">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
                <a href="{{ route('inicio') }}" class="text-lg font-semibold tracking-tight">{{ config('app.name') }}</a>
                <div class="flex items-center gap-3 text-sm">
                    <span class="hidden text-stone-600 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="boton-secundario py-1.5">Cerrar sesión</button>
                    </form>
                </div>
                <nav aria-label="Módulos" class="-mx-1 flex w-full gap-1 overflow-x-auto text-sm">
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
                </nav>
            </div>
        </header>
    @endauth

    <main class="mx-auto max-w-6xl px-4 py-8">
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
