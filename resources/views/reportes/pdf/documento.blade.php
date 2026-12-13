<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }} · B.O.O.K.</title>
    <style>
        @page { margin: 118px 40px 62px 40px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1F3A26; line-height: 1.45; }

        /* Membrete: franja verde con el logo, repetida en cada página. */
        header { position: fixed; top: -102px; left: 0; right: 0; height: 82px; }
        .membrete { width: 100%; border-collapse: collapse; background: #386641; border-bottom: 4px solid #B08968; }
        .membrete td { padding: 11px 14px; vertical-align: middle; }
        .membrete .logo { width: 72px; padding-right: 0; }
        .membrete img { width: 54px; height: 54px; }
        .marca { font-family: 'DejaVu Serif', serif; font-size: 22px; font-weight: bold; color: #fff; letter-spacing: 1.5px; line-height: 1.1; }
        .marca span { color: #E4D5B7; }
        .sub { font-size: 8px; color: #DCE8B4; margin-top: 3px; }
        .titulo-doc { text-align: right; }
        .titulo-doc strong { display: block; font-family: 'DejaVu Serif', serif; font-size: 14px; color: #fff; }
        .titulo-doc span { font-size: 8px; color: #DCE8B4; }

        .ficha { width: 100%; border-collapse: collapse; margin-bottom: 18px; background: #F4F7E7; border: 1px solid #DCE8B4; border-left: 4px solid #6A994E; }
        .ficha td { padding: 8px 11px; font-size: 9.5px; vertical-align: top; width: 25%; }
        .ficha b { display: block; font-size: 7px; letter-spacing: .8px; text-transform: uppercase; color: #6A994E; margin-bottom: 1px; }

        h2 { font-family: 'DejaVu Serif', serif; font-size: 13.5px; color: #386641; margin: 22px 0 8px; padding: 2px 0 4px 9px; border-left: 4px solid #B08968; border-bottom: 1px solid #DCE8B4; page-break-after: avoid; }
        h2 small { font-family: 'DejaVu Sans', sans-serif; font-size: 8px; font-weight: normal; color: #6b6b5e; }

        table.datos { width: 100%; border-collapse: collapse; margin-bottom: 4px; border-bottom: 2px solid #386641; }
        table.datos th { background: #DCE8B4; color: #1F3A26; text-align: left; font-size: 7.5px; letter-spacing: .6px; text-transform: uppercase; padding: 7px 7px; border-bottom: 2px solid #386641; }
        table.datos td { padding: 6px 7px; border-bottom: 1px solid #E8EEDA; font-size: 9px; vertical-align: middle; }
        table.datos tr:nth-child(even) td { background: #F9FBF1; }
        table.datos tr { page-break-inside: avoid; }
        table.datos th.der, table.datos td.der, .der { text-align: right; } table.datos th.centro, table.datos td.centro, .centro { text-align: center; }

        .kpis { width: 100%; border-collapse: separate; border-spacing: 7px 0; margin: 0 -7px 6px; }
        .kpis td { width: 25%; border: 1px solid #DCE8B4; border-top: 4px solid #6A994E; padding: 10px 8px; background: #F9FBF1; text-align: center; }
        .kpis b { display: block; font-size: 7px; letter-spacing: .8px; text-transform: uppercase; color: #6A994E; margin-bottom: 3px; }
        .kpis strong { font-family: 'DejaVu Serif', serif; font-size: 15px; color: #1F3A26; }

        .precio { color: #7D5A3C; font-weight: bold; }
        .barra { background: #E8EEDA; height: 8px; width: 100%; }
        .barra div { background: #6A994E; height: 8px; }
        .barra .tierra { background: #B08968; }
        .pill { display: inline-block; padding: 1px 7px; font-size: 7.5px; font-weight: bold; border: 1px solid #A7C957; background: #DCE8B4; color: #2C5134; }
        .pill.rojo { background: #FBE9EA; border-color: #E4A3A8; color: #8A1C26; }
        .pill.tierra { background: #F3E9DF; border-color: #B08968; color: #7D5A3C; }
        .vacio { padding: 12px; color: #6b6b5e; font-style: italic; background: #F9FBF1; border: 1px dashed #A7C957; text-align: center; }
        .nota { font-size: 8px; color: #6b6b5e; margin-top: 3px; }
        .cierre { margin-top: 18px; padding-top: 8px; border-top: 1px solid #DCE8B4; }
        .salto { page-break-before: always; }
    </style>
</head>
<body>
    <header>
        <table class="membrete">
            <tr>
                <td class="logo"><img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('img/icono-192.png'))) }}" alt="Logo de B.O.O.K."></td>
                <td>
                    <div class="marca">B<span>.</span>O<span>.</span>O<span>.</span>K<span>.</span></div>
                    <div class="sub">Biblioteca Online de Obras y Kiosco Digital</div>
                </td>
                <td class="titulo-doc"><strong>{{ $titulo }}</strong><span>Generado el {{ $generado->format('d/m/Y H:i') }}</span></td>
            </tr>
        </table>
    </header>

    <table class="ficha">
        <tr>
            <td><b>Período</b>{{ \Carbon\Carbon::parse($datos['filtros']['desde'])->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($datos['filtros']['hasta'])->format('d/m/Y') }}</td>
            <td><b>Formato</b>{{ $formatos[$datos['filtros']['formato']] }}</td>
            <td><b>Categoría</b>{{ $categoria ?? 'Todas' }}</td>
            <td><b>Generado por</b>{{ $usuario }}</td>
        </tr>
    </table>

    @foreach ($secciones as $i => $seccion)
        @if ($i > 0)<div class="salto"></div>@endif
        @include('reportes.pdf._'.$seccion)
    @endforeach

    <p class="nota cierre">Solo se consideran facturas pagadas; las cifras de ventas no incluyen ISV. Documento generado automáticamente por B.O.O.K.</p>
</body>
</html>
