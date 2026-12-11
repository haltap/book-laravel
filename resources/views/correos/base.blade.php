<!DOCTYPE html>
<html lang="es" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('asunto')</title>
    <style>
        @media only screen and (max-width: 560px) {
            .contenedor { width: 100% !important; }
            .cuerpo { padding: 20px 18px !important; }
            .boton a { display: block !important; text-align: center !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#EEF3DD;font-family:Arial,Helvetica,sans-serif;color:#1F3A26;-webkit-text-size-adjust:100%">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#EEF3DD">@yield('previa')</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#EEF3DD">
        <tr><td align="center" style="padding:28px 12px">
            <table role="presentation" class="contenedor" width="560" cellpadding="0" cellspacing="0" style="width:560px;max-width:100%;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #DCE8B4">
                <tr><td style="background:#386641;padding:20px 28px">
                    <span style="font-size:24px;font-weight:bold;letter-spacing:1px;color:#ffffff">B<span style="color:#DCE8B4">.</span>O<span style="color:#DCE8B4">.</span>O<span style="color:#DCE8B4">.</span>K<span style="color:#DCE8B4">.</span></span>
                    <span style="display:block;font-size:12px;color:#DCE8B4;margin-top:2px">Biblioteca Online de Obras y Kiosco Digital</span>
                </td></tr>
                <tr><td style="height:4px;background:#B08968;font-size:0;line-height:0">&nbsp;</td></tr>
                <tr><td class="cuerpo" style="padding:28px">
                    @yield('contenido')
                </td></tr>
                <tr><td style="background:#F4F7E8;padding:16px 28px;border-top:1px solid #DCE8B4">
                    <p style="margin:0;font-size:12px;line-height:1.5;color:#4f5f52">
                        Recibe este mensaje porque se usó su correo en {{ config('app.name') }}. Si no fue usted, ignórelo; no se hará ningún cambio.<br>
                        <a href="{{ url('/') }}" style="color:#386641">{{ parse_url(config('app.url'), PHP_URL_HOST) ?: config('app.url') }}</a> · Choluteca, Honduras
                    </p>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
