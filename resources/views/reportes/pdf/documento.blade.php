<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }} · B.O.O.K.</title>
    <style>
        @page { margin: 96px 40px 60px 40px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1F3A26; line-height: 1.45; }
        header { position: fixed; top: -80px; left: 0; right: 0; height: 66px; border-bottom: 3px solid #386641; }
        .marca { font-family: 'DejaVu Serif', serif; font-size: 22px; font-weight: bold; color: #386641; letter-spacing: 1px; }
        .marca span { color: #B08968; }
        .sub { font-size: 8px; color: #6b6b5e; margin-top: 1px; }
        .titulo-doc { position: absolute; right: 0; top: 2px; text-align: right; }
        .titulo-doc strong { display: block; font-family: 'DejaVu Serif', serif; font-size: 14px; color: #1F3A26; }
        .titulo-doc span { font-size: 8px; color: #6b6b5e; }
        .ficha { width: 100%; border-collapse: collapse; margin-bottom: 14px; background: #F4F7E7; border: 1px solid #DCE8B4; }
        .ficha td { padding: 5px 9px; font-size: 9px; vertical-align: top; }
        .ficha b { display: block; font-size: 7px; letter-spacing: .6px; text-transform: uppercase; color: #6A994E; }
        h2 { font-family: 'DejaVu Serif', serif; font-size: 13px; color: #386641; margin: 18px 0 6px; padding-bottom: 3px; border-bottom: 1px solid #DCE8B4; page-break-after: avoid; }
        h2 small { font-family: 'DejaVu Sans', sans-serif; font-size: 8px; font-weight: normal; color: #6b6b5e; }
        table.datos { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        table.datos th { background: #386641; color: #fff; text-align: left; font-size: 8px; letter-spacing: .4px; text-transform: uppercase; padding: 5px 6px; }
        table.datos td { padding: 4px 6px; border-bottom: 1px solid #E8EEDA; font-size: 9px; }
        table.datos tr:nth-child(even) td { background: #F9FBF1; }
        table.datos tr { page-break-inside: avoid; }
        table.datos th.der, table.datos td.der, .der { text-align: right; } table.datos th.centro, table.datos td.centro, .centro { text-align: center; }
        .kpis { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin: 0 -6px 4px; }
        .kpis td { width: 25%; border: 1px solid #DCE8B4; border-left: 4px solid #A7C957; padding: 7px 9px; background: #fff; }
        .kpis b { display: block; font-size: 7px; letter-spacing: .6px; text-transform: uppercase; color: #6A994E; }
        .kpis strong { font-family: 'DejaVu Serif', serif; font-size: 15px; color: #1F3A26; }
        .precio { color: #7D5A3C; font-weight: bold; }
        .barra { background: #DCE8B4; height: 7px; width: 100%; }
        .barra div { background: #6A994E; height: 7px; }
        .barra .tierra { background: #B08968; }
        .pill { display: inline-block; padding: 1px 6px; font-size: 7.5px; font-weight: bold; border: 1px solid #A7C957; background: #DCE8B4; color: #2C5134; }
        .pill.rojo { background: #FBE9EA; border-color: #E4A3A8; color: #8A1C26; }
        .pill.tierra { background: #F3E9DF; border-color: #B08968; color: #7D5A3C; }
        .vacio { padding: 10px; color: #6b6b5e; font-style: italic; background: #F9FBF1; border: 1px dashed #DCE8B4; }
        .nota { font-size: 8px; color: #6b6b5e; margin-top: 3px; }
        .salto { page-break-before: always; }
    </style>
</head>
<body>
    <header>
        <div class="marca">B<span>.</span>O<span>.</span>O<span>.</span>K<span>.</span></div>
        <div class="sub">Biblioteca Online de Obras y Kiosco Digital</div>
        <div class="titulo-doc"><strong>{{ $titulo }}</strong><span>Generado el {{ $generado->format('d/m/Y H:i') }}</span></div>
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

    <p class="nota" style="margin-top:14px">Solo se consideran facturas pagadas; las cifras de ventas no incluyen ISV. Documento generado automáticamente por B.O.O.K.</p>
</body>
</html>
