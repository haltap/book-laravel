<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }} · B.O.O.K.</title>
    <style>
        @page { margin: 138px 40px 62px 40px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1F3A26; line-height: 1.45; counter-reset: capitulo; }

        /* Membrete: la repisa con lomos de los correos y las facturas, repetida en cada página. */
        header { position: fixed; top: -116px; left: 0; right: 0; height: 100px; }
        .membrete { position: absolute; top: 0; left: 0; right: 0; height: 88px; background: #21422B; }
        .logo { position: absolute; top: 18px; left: 18px; width: 46px; height: 46px; }
        .marca { position: absolute; top: 19px; left: 76px; font-family: 'DejaVu Serif', serif; font-size: 21px; color: #FFFDF6; letter-spacing: 5px; line-height: 1.1; }
        .marca span { color: #D9A066; }
        .sub { position: absolute; top: 49px; left: 76px; font-size: 7px; letter-spacing: 1.8px; text-transform: uppercase; color: #B9CF9C; }
        .titulo-doc { position: absolute; top: 14px; right: 18px; width: 340px; text-align: right; }
        .titulo-doc strong { display: block; font-family: 'DejaVu Serif', serif; font-size: 14px; color: #FFFDF6; line-height: 1.25; }
        .titulo-doc span { font-size: 7.5px; color: #B9CF9C; }
        .lomo { position: absolute; }
        .tabla-madera { position: absolute; top: 88px; left: 0; right: 0; height: 7px; background: #B08968; border-bottom: 3px solid #7C5A42; }

        /* Filtros aplicados: una ficha de catálogo. */
        .ficha { width: 100%; border-collapse: collapse; margin-bottom: 18px; background: #F2E8CF; border-bottom: 2px dashed #B08968; }
        .ficha td { padding: 10px 12px; font-size: 9.5px; vertical-align: top; width: 25%; font-family: 'DejaVu Serif', serif; }
        .ficha b { display: block; font-family: 'DejaVu Sans', sans-serif; font-size: 6.5px; letter-spacing: 1.6px; text-transform: uppercase; color: #7C5A42; margin-bottom: 2px; }

        /* Cada apartado es un capítulo. */
        h2 { font-family: 'DejaVu Serif', serif; font-weight: normal; font-size: 15px; color: #21422B; margin: 24px 0 9px; padding-bottom: 5px; border-bottom: 1px dotted #B08968; page-break-after: avoid; counter-increment: capitulo; }
        h2:before { content: counter(capitulo, upper-roman) "   "; font-size: 12px; color: #A8472F; }
        h2 small { font-family: 'DejaVu Sans', sans-serif; font-size: 7.5px; color: #6b6a58; }

        table.datos { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        table.datos th { text-align: left; font-size: 6.8px; letter-spacing: 1.4px; text-transform: uppercase; color: #7C5A42; padding: 3px 7px 6px; border-bottom: 2px solid #21422B; }
        table.datos td { padding: 7px 7px; border-bottom: 1px dotted #C9B98F; font-size: 9px; vertical-align: middle; }
        table.datos tr { page-break-inside: avoid; }
        table.datos td strong { font-family: 'DejaVu Serif', serif; }
        table.datos th.der, table.datos td.der, .der { text-align: right; }
        table.datos th.centro, table.datos td.centro, .centro { text-align: center; }
        /* La columna del puesto lleva el color de un lomo. */
        table.datos td.centro { border-left: 6px solid #6A994E; font-family: 'DejaVu Serif', serif; color: #7C5A42; }
        table.datos tr:nth-child(3n) td.centro { border-left-color: #B85C3E; }
        table.datos tr:nth-child(3n+1) td.centro { border-left-color: #D9A066; }

        /* Cifras: recibos. */
        .kpis { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 0 -8px 8px; }
        .kpis td { width: 25%; background: #FBF6E6; border-top: 5px solid #21422B; border-bottom: 2px dashed #B08968; padding: 10px 8px 11px; text-align: center; }
        .kpis b { display: block; font-size: 6.5px; letter-spacing: 1.4px; text-transform: uppercase; color: #7C5A42; margin-bottom: 4px; }
        .kpis strong { font-family: 'DejaVu Serif', serif; font-weight: normal; font-size: 16px; color: #21422B; }

        .precio { color: #7D5A3C; font-weight: bold; }
        .barra { background: #F2E8CF; height: 9px; width: 100%; }
        .barra div { background: #6A994E; height: 7px; border-bottom: 2px solid #21422B; }
        .barra .tierra { background: #B08968; border-bottom-color: #7C5A42; }
        .pill { display: inline-block; padding: 1px 7px; font-size: 7px; font-weight: bold; letter-spacing: .6px; text-transform: uppercase; border: 1px solid #6A994E; color: #2C5134; }
        .pill.rojo { border-color: #A8472F; color: #A8472F; }
        .pill.tierra { border-color: #B08968; color: #7D5A3C; }
        .vacio { padding: 12px; color: #6b6a58; font-style: italic; background: #FBF6E6; border: 1px dashed #B08968; text-align: center; }
        .nota { font-size: 8px; color: #6b6a58; margin-top: 4px; }
        .cierre { margin-top: 22px; text-align: center; }
        .florete { display: block; font-family: 'DejaVu Serif', serif; font-size: 15px; color: #B08968; margin-bottom: 3px; }
        .salto { page-break-before: always; }
    </style>
</head>
<body>
    <header>
        <div class="membrete">
            <img class="logo" src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('img/icono-192.png'))) }}" alt="Logo de B.O.O.K.">
            <div class="marca">B<span>·</span>O<span>·</span>O<span>·</span>K</div>
            <div class="sub">Librería y biblioteca · Choluteca</div>
            <div class="titulo-doc"><strong>{{ $titulo }}</strong><span>Generado el {{ $generado->format('d/m/Y H:i') }}</span></div>
            @php $desdeDerecha = 18; @endphp
            @foreach ([[12,24,'#6A994E'],[10,30,'#E9DFC4'],[9,20,'#A7C957'],[15,32,'#BC4B32'],[7,22,'#D9A066'],[12,28,'#8C6248'],[9,23,'#F2E8CF'],[10,34,'#6A994E'],[8,20,'#B85C3E'],[13,27,'#E9DFC4'],[8,31,'#A7C957'],[11,23,'#D9A066']] as [$ancho, $alto, $color])
                <div class="lomo" style="right: {{ $desdeDerecha }}px; top: {{ 88 - $alto }}px; width: {{ $ancho }}px; height: {{ $alto }}px; background: {{ $color }};"></div>
                @php $desdeDerecha += $ancho + 2; @endphp
            @endforeach
        </div>
        <div class="tabla-madera"></div>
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

    <p class="nota cierre"><span class="florete">&#9670;</span>Solo se consideran facturas pagadas; las cifras de ventas no incluyen ISV. Documento generado automáticamente por B.O.O.K.</p>
</body>
</html>
