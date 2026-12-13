<!DOCTYPE html>
<html lang="es" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('asunto')</title>
    <style>
        @media only screen and (max-width: 600px) {
            .contenedor { width: 100% !important; }
            .cuerpo { padding: 28px 20px !important; }
            .titular { font-size: 27px !important; }
            .boton, .boton a { display: block !important; width: 100% !important; box-sizing: border-box; text-align: center !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#EDE6D3;font-family:Arial,Helvetica,sans-serif;color:#1F3A26;-webkit-text-size-adjust:100%">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#EDE6D3">@yield('previa')</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#EDE6D3">
        <tr><td align="center" style="padding:28px 12px">
            <table role="presentation" class="contenedor" width="580" cellpadding="0" cellspacing="0" style="width:580px;max-width:100%;background:#FFFDF6">

                {{-- Cabecera: nombre de la librería y una repisa con lomos de libros hecha solo con celdas. --}}
                <tr><td bgcolor="#21422B" style="background:#21422B;padding:22px 28px 0">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="54" valign="middle"><img src="{{ $message->embed(public_path('img/logo.png')) }}" alt="Logo de B.O.O.K." width="44" height="44" style="display:block;border-radius:8px"></td>
                            <td valign="middle">
                                <span style="display:block;font-family:Georgia,'Times New Roman',serif;font-size:24px;letter-spacing:5px;color:#FFFDF6">B<span style="color:#D9A066">·</span>O<span style="color:#D9A066">·</span>O<span style="color:#D9A066">·</span>K</span>
                                <span style="display:block;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#B9CF9C">Librería y biblioteca · Choluteca</span>
                            </td>
                        </tr>
                    </table>
                    <table role="presentation" align="right" cellpadding="0" cellspacing="0" style="margin-top:6px">
                        <tr valign="bottom">
                            @foreach ([[14,46,'#D9A066'],[10,58,'#A7C957'],[18,50,'#E9DFC4'],[9,40,'#B85C3E'],[13,62,'#6A994E'],[11,48,'#F2E8CF'],[16,54,'#8C6248'],[8,44,'#D9A066'],[20,58,'#BC4B32'],[10,50,'#A7C957'],[13,38,'#E9DFC4'],[15,56,'#6A994E']] as [$ancho, $alto, $color])
                                <td valign="bottom" style="padding:0 1px;font-size:0;line-height:0">
                                    <table role="presentation" cellpadding="0" cellspacing="0"><tr><td width="{{ $ancho }}" height="{{ $alto }}" bgcolor="{{ $color }}" style="width:{{ $ancho }}px;height:{{ $alto }}px;background:{{ $color }};border-radius:2px 2px 0 0;font-size:0;line-height:0">&nbsp;</td></tr></table>
                                </td>
                            @endforeach
                        </tr>
                    </table>
                </td></tr>
                <tr><td height="9" bgcolor="#B08968" style="height:9px;background:#B08968;font-size:0;line-height:0">&nbsp;</td></tr>
                <tr><td height="4" bgcolor="#7C5A42" style="height:4px;background:#7C5A42;font-size:0;line-height:0">&nbsp;</td></tr>

                <tr><td class="cuerpo" style="padding:36px 42px 34px">
                    <p style="margin:0 0 18px"><span style="display:inline-block;border:2px solid #A8472F;outline:1px solid #A8472F;outline-offset:2px;color:#A8472F;font-size:11px;font-weight:bold;letter-spacing:3px;text-transform:uppercase;padding:5px 12px;transform:rotate(-2deg)">@yield('sello')</span></p>
                    @yield('contenido')
                </td></tr>

                {{-- Colofón, como la última página de un libro. --}}
                <tr><td align="center" style="padding:4px 40px 28px">
                    <p style="margin:0 0 10px;font-family:Georgia,'Times New Roman',serif;font-size:18px;color:#B08968">&#10086;</p>
                    <p style="margin:0 0 8px;font-family:Georgia,'Times New Roman',serif;font-style:italic;font-size:14px;color:#386641">Lea, descubra y vuelva por más.</p>
                    <p style="margin:0;font-size:11px;line-height:1.7;color:#6b6a58">
                        Recibe este mensaje porque se usó su correo en B.O.O.K. Si no fue usted, ignórelo.<br>
                        <a href="{{ route('tienda.index') }}" style="color:#386641">Visitar el catálogo</a>
                    </p>
                </td></tr>
                <tr><td height="8" bgcolor="#21422B" style="height:8px;background:#21422B;font-size:0;line-height:0">&nbsp;</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
