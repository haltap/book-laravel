{{-- Lector a pantalla completa, sin el menú de la tienda. Tema claro u oscuro. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Leyendo {{ $licencia->libro->titulo }} · {{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/lector.js'])
</head>
<body class="antialiased">
    <div class="lector" data-tema="claro" @if ($hayArchivo) data-lector data-archivo="{{ route('estanteria.archivo', $licencia->licenciaLecturaId) }}" data-avance="{{ route('estanteria.avance', $licencia->licenciaLecturaId) }}" data-pagina="{{ $licencia->paginaActual }}" data-porcentaje="{{ (float) $licencia->porcentajeAvance }}" @endif>
        <header class="lector-barra">
            <a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" class="lector-boton"><x-heroicon-o-arrow-left class="size-5" aria-hidden="true" /><span class="sr-only">Volver a la ficha</span></a>
            <h1 class="min-w-0 flex-1 truncate text-base font-semibold sm:text-lg">{{ $licencia->libro->titulo }}</h1>
            @if ($hayArchivo)
                <div class="order-last flex w-full items-center justify-center gap-1 sm:order-none sm:w-auto">
                    <label for="parte" class="sr-only">Capítulo o parte</label>
                    <select id="parte" data-selector class="lector-selector"></select>
                    <button type="button" data-menos class="lector-boton"><x-heroicon-o-magnifying-glass-minus class="size-5" aria-hidden="true" /><span class="sr-only">Alejar</span></button>
                    <span data-zoom class="min-w-12 text-center text-sm tabular-nums" aria-live="polite"></span>
                    <button type="button" data-mas class="lector-boton"><x-heroicon-o-magnifying-glass-plus class="size-5" aria-hidden="true" /><span class="sr-only">Acercar</span></button>
                </div>
                <button type="button" data-cambiar-tema aria-pressed="false" class="lector-boton"><x-heroicon-o-moon class="size-5" aria-hidden="true" /><span class="sr-only">Tema oscuro</span></button>
            @endif
        </header>

        <main class="lector-area" data-area>
            @if ($hayArchivo)
                <p data-cargando role="status" class="py-16 text-center">Abriendo el libro…</p>
                <p data-error hidden role="alert" class="py-16 text-center">No se pudo abrir el libro. Recargue la página.</p>
                <canvas data-hoja role="img" class="mx-auto block rounded-sm bg-white shadow-xl"></canvas>
                <noscript>
                    <iframe src="{{ route('estanteria.archivo', $licencia->licenciaLecturaId) }}" title="{{ $licencia->libro->titulo }}" class="h-[80vh] w-full bg-white"></iframe>
                </noscript>
            @else
                <p class="py-16 text-center">El archivo de este libro todavía no está disponible. Comuníquese con la librería.</p>
            @endif
        </main>

        @if ($hayArchivo)
            <footer class="lector-pie">
                <div class="h-1 w-full bg-bosque-100"><div data-barra class="h-1 bg-bosque-500 transition-[width] duration-300" style="width:0"></div></div>
                <div class="flex items-center justify-between gap-3 px-3 py-2">
                    <button type="button" data-anterior class="boton-secundario"><x-heroicon-o-chevron-left class="size-5" aria-hidden="true" />Anterior</button>
                    <p class="text-center text-sm"><span data-contador aria-live="polite" class="font-semibold tabular-nums"></span><span data-guardado role="status" class="block text-xs"></span></p>
                    <button type="button" data-siguiente class="boton-primario">Siguiente<x-heroicon-o-chevron-right class="size-5" aria-hidden="true" /></button>
                </div>
            </footer>
        @endif
    </div>
</body>
</html>
