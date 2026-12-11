<!DOCTYPE html>
<html lang="es">
<body style="margin:0;background:#fbf5ec;font-family:Arial,Helvetica,sans-serif;color:#2b1a2e">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:32px 12px">
        <tr><td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#fff;border-radius:12px;padding:28px">
                <tr><td>
                    <p style="margin:0;font-size:22px;font-weight:800;letter-spacing:-0.5px">B<span style="color:#e4572e">.</span>O<span style="color:#e4572e">.</span>O<span style="color:#e4572e">.</span>K<span style="color:#e4572e">.</span></p>
                    @if ($rutaFoto)
                        <img src="{{ $message->embed($rutaFoto) }}" alt="Su foto de perfil" width="72" height="72" style="display:block;margin:20px 0 0;border-radius:36px;object-fit:cover">
                    @endif
                    <h1 style="font-size:18px;margin:20px 0 8px">Hola, {{ $usuario->name }}</h1>
                    <p style="font-size:15px;line-height:1.6;margin:0 0 8px">Su cuenta fue creada. Su usuario es <strong>{{ $usuario->email }}</strong> y su contraseña es la que eligió al registrarse.</p>
                    <p style="font-size:15px;line-height:1.6;margin:0 0 20px">Confirme su correo para poder comprar:</p>
                    <p style="margin:0 0 20px"><a href="{{ $enlace }}" style="display:inline-block;background:#b45309;color:#fff;text-decoration:none;padding:12px 20px;border-radius:8px;font-weight:bold">Confirmar mi cuenta</a></p>
                    <p style="font-size:12px;color:#6b5a68;margin:0">El enlace vence en 60 minutos. Si usted no creó la cuenta, ignore este mensaje.</p>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
