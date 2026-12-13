{{-- Marco común de login y registro: marca, pestañas «Iniciar sesión | Crear cuenta» y tarjeta. --}}
@props(['activa' => 'login', 'titulo', 'subtitulo' => null, 'ancho' => 'max-w-md'])
<x-estanteria-fondo />
<div {{ $attributes->class(['mx-auto w-full', $ancho]) }}>
    <header class="text-center">
        <a href="{{ route('tienda.index') }}" class="font-display text-3xl font-bold text-tinta" aria-label="B.O.O.K., ir al catálogo">B<span class="text-tierra">.</span>O<span class="text-tierra">.</span>O<span class="text-tierra">.</span>K<span class="text-tierra">.</span></a>
        <p class="mt-1 text-sm text-stone-600">Biblioteca Online de Obras y Kiosco Digital</p>
    </header>

    <nav aria-label="Acceso" class="mt-6 grid grid-cols-2 gap-1 rounded-full border border-bosque-300 bg-bosque-100 p-1 text-sm font-semibold">
        @foreach (['login' => ['Iniciar sesión', route('login')], 'registro' => ['Crear cuenta', route('registro')]] as $clave => [$texto, $url])
            <a href="{{ $url }}" @if ($activa === $clave) aria-current="page" @endif
               class="rounded-full px-4 py-2 text-center text-bosque-900 hover:bg-white/60 aria-[current=page]:bg-bosque-700 aria-[current=page]:text-white aria-[current=page]:shadow-sm">{{ $texto }}</a>
        @endforeach
    </nav>

    <section class="tarjeta mt-4 p-6 sm:p-8" aria-labelledby="acceso-titulo">
        <h1 id="acceso-titulo" class="text-xl font-semibold tracking-tight">{{ $titulo }}</h1>
        @if ($subtitulo)<p class="mt-1 text-sm text-stone-600">{{ $subtitulo }}</p>@endif
        {{ $slot }}
    </section>
</div>
