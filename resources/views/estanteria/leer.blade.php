{{-- Lector a pantalla completa, sin el menú de la tienda. Tema claro u oscuro. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-iconos-navegador />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Leyendo {{ $licencia->libro->titulo }} · {{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/lector.js'])
</head>
<body class="antialiased">
    <div class="lector" data-tema="claro" @if ($hayArchivo) data-lector data-archivo="{{ route('estanteria.archivo', $licencia->licenciaLecturaId) }}" data-avance="{{ route('estanteria.avance', $licencia->licenciaLecturaId) }}" data-pagina="{{ $licencia->paginaActual }}" data-porcentaje="{{ (float) $licencia->porcentajeAvance }}" @endif>
        <header class="lector-barra">
            <a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" data-volver class="lector-boton lector-volver">
                <x-heroicon-o-arrow-left class="size-5" aria-hidden="true" /><span class="sr-only sm:not-sr-only">Ficha</span><span class="sr-only">: volver a la ficha del libro</span>
            </a>
            <div class="min-w-0 flex-1">
                <h1 class="truncate text-base font-semibold leading-tight sm:text-lg">{{ $licencia->libro->titulo }}</h1>
                <p data-parte class="lector-suave truncate text-xs"></p>
            </div>
            <a href="{{ route('estanteria.biblioteca') }}" class="lector-boton"><x-heroicon-o-building-library class="size-5" aria-hidden="true" /><span class="sr-only">Ir a mi biblioteca</span></a>
            @if ($hayArchivo)
                <button type="button" data-cambiar-tema aria-pressed="false" class="lector-boton"><x-heroicon-o-moon class="size-5" aria-hidden="true" /><span class="sr-only">Tema oscuro</span></button>
                <div class="lector-herramientas" role="group" aria-label="Capítulo y tamaño de la página">
                    <label for="parte" class="sr-only">Capítulo o parte</label>
                    <select id="parte" data-selector class="lector-selector"></select>
                    <button type="button" data-menos class="lector-boton"><x-heroicon-o-magnifying-glass-minus class="size-5" aria-hidden="true" /><span class="sr-only">Alejar (tecla menos)</span></button>
                    <span data-zoom class="min-w-12 text-center text-sm tabular-nums" aria-live="polite"></span>
                    <button type="button" data-mas class="lector-boton"><x-heroicon-o-magnifying-glass-plus class="size-5" aria-hidden="true" /><span class="sr-only">Acercar (tecla más)</span></button>
                    <button type="button" data-ajuste aria-pressed="false" title="Ver la página completa" class="lector-boton"><x-heroicon-o-document class="size-5" aria-hidden="true" /><span class="sr-only">Ver la página completa</span></button>
                    <button type="button" data-vertical aria-pressed="false" title="Lectura vertical (V)" class="lector-boton"><x-heroicon-o-arrows-up-down class="size-5" aria-hidden="true" /><span class="sr-only">Lectura vertical, todas las páginas seguidas</span></button>
                    <button type="button" data-pantalla aria-pressed="false" title="Pantalla completa (F)" class="lector-boton" hidden>
                        <span data-icono-ampliar><x-heroicon-o-arrows-pointing-out class="size-5" aria-hidden="true" /></span>
                        <span data-icono-reducir hidden><x-heroicon-o-arrows-pointing-in class="size-5" aria-hidden="true" /></span>
                        <span class="sr-only">Pantalla completa</span>
                    </button>
                    <button type="button" data-ocultar title="Ocultar las barras (H)" class="lector-boton"><x-heroicon-o-eye-slash class="size-5" aria-hidden="true" /><span class="sr-only">Ocultar las barras de arriba y abajo</span></button>
                </div>
            @endif
        </header>

        @if ($hayArchivo)
            <button type="button" data-mostrar-barras title="Mostrar las barras (H)" class="lector-boton lector-mostrar"><x-heroicon-o-eye class="size-5" aria-hidden="true" /><span class="sr-only">Mostrar las barras</span></button>
        @endif

        <main class="lector-area" data-area tabindex="-1">
            @if ($hayArchivo)
                <p data-cargando role="status" class="py-16 text-center">Abriendo el libro…</p>
                <p data-error hidden role="alert" class="py-16 text-center">No se pudo abrir el libro. Recargue la página.</p>
                <canvas data-hoja role="img" class="mx-auto block rounded-sm bg-white shadow-xl"></canvas>
                <div data-columna hidden></div>
                <noscript>
                    <iframe src="{{ route('estanteria.archivo', $licencia->licenciaLecturaId) }}" title="{{ $licencia->libro->titulo }}" class="h-[80vh] w-full bg-white"></iframe>
                </noscript>
            @else
                <p class="py-16 text-center">El archivo de este libro todavía no está disponible. Comuníquese con la librería.</p>
            @endif
        </main>

        @if ($hayArchivo)
            <footer class="lector-pie">
                <div class="h-1.5 w-full bg-bosque-100" aria-hidden="true"><div data-barra class="h-1.5 bg-bosque-500 transition-[width] duration-300" style="width:0"></div></div>
                <div class="mx-auto max-w-3xl px-3 py-2">
                    <label for="pagina" class="sr-only">Ir a la página</label>
                    <input id="pagina" type="range" min="1" max="1" step="1" value="1" data-deslizador class="lector-deslizador">
                    <div class="flex items-center justify-between gap-3">
                        <button type="button" data-anterior class="boton-secundario"><x-heroicon-o-chevron-left class="size-5" aria-hidden="true" /><span class="sr-only sm:not-sr-only">Anterior</span></button>
                        <p class="text-center text-sm"><span data-contador aria-live="polite" class="font-semibold tabular-nums"></span><span data-porciento class="lector-suave ml-2 tabular-nums"></span><span data-guardado role="status" class="lector-suave block text-xs"></span></p>
                        <button type="button" data-siguiente class="boton-primario"><span class="sr-only sm:not-sr-only">Siguiente</span><x-heroicon-o-chevron-right class="size-5" aria-hidden="true" /></button>
                    </div>
                    <p class="lector-suave mt-1 hidden text-center text-xs lg:block">Teclado: ← → pasan la página · + − cambian el tamaño · V lectura vertical · F pantalla completa · H oculta las barras · Esc vuelve a la ficha</p>
                </div>
            </footer>
        @endif
    </div>
</body>
</html>
