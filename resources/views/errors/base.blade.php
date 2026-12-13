{{-- Pantalla de error con salida. Estilos propios: funciona aunque falle el resto de la aplicación. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-iconos-navegador />
    <title>@yield('titulo') · B.O.O.K.</title>
    <style>
        body{margin:0;min-height:100vh;display:grid;place-items:center;background:#FAF8F2;color:#1F3A26;font-family:system-ui,sans-serif;text-align:center;padding:1.5rem}
        h1{font-family:Georgia,serif;font-size:1.8rem;margin:.5rem 0}
        p{color:#57534e;max-width:26rem;line-height:1.6;margin:0 auto 1.5rem}
        a{display:inline-block;margin:.25rem;padding:.7rem 1.2rem;border-radius:.5rem;text-decoration:none;font-weight:600}
        .a{background:#386641;color:#fff}.b{border:1px solid #d6d3d1;background:#fff;color:#1F3A26}
        small{color:#B08968;font-weight:700;letter-spacing:.1em}
    </style>
</head>
<body>
    <main>
        <small>@yield('codigo')</small>
        <h1>@yield('titulo')</h1>
        <p>@yield('mensaje')</p>
        <a class="a" href="{{ url('/') }}">Ir al catálogo</a>
        <a class="b" href="{{ url()->previous() }}">Volver</a>
    </main>
</body>
</html>
