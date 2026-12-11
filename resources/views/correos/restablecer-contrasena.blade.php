<!DOCTYPE html>
<html lang="es">
<body style="margin:0;background:#fbf6ec;font-family:Arial,Helvetica,sans-serif;color:#2b1a2e">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:32px 12px">
        <tr><td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#fff;border-radius:12px;padding:28px">
                <tr><td>
                    <h1 style="font-size:18px;margin:0 0 8px">Hola, {{ $usuario->name }}</h1>
                    <p style="font-size:15px;line-height:1.6;margin:0 0 20px">Recibimos una solicitud para cambiar la contraseña de {{ $usuario->email }}.</p>
                    <p style="margin:0 0 20px"><a href="{{ $enlace }}" style="display:inline-block;background:#b45309;color:#fff;text-decoration:none;padding:12px 20px;border-radius:8px;font-weight:bold">Elegir una contraseña nueva</a></p>
                    <p style="font-size:12px;color:#6b5a68;margin:0">El enlace vence en 60 minutos y sirve una sola vez. Si usted no lo pidió, ignore este mensaje.</p>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
