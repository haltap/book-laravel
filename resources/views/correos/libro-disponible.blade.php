<!DOCTYPE html>
<html lang="es">
<body style="margin:0;background:#fbf5ec;font-family:Arial,Helvetica,sans-serif;color:#2b1a2e">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:32px 12px">
        <tr><td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#fff;border-radius:12px;padding:28px">
                <tr><td>
                    <p style="margin:0;font-size:22px;font-weight:800;letter-spacing:-0.5px">B<span style="color:#e4572e">.</span>O<span style="color:#e4572e">.</span>O<span style="color:#e4572e">.</span>K<span style="color:#e4572e">.</span></p>
                    <h1 style="font-size:18px;margin:20px 0 8px">Hola, {{ $seguimiento->cliente->nombreCompleto }}</h1>
                    <p style="font-size:15px;line-height:1.6;margin:0 0 16px">
                        El libro que esperaba volvió a nuestro inventario:
                    </p>
                    <p style="font-size:16px;font-weight:bold;margin:0 0 4px">{{ $seguimiento->libro->titulo }}</p>
                    <p style="font-size:13px;color:#6b5a68;margin:0 0 20px">ISBN {{ $seguimiento->libro->isbn }} · L {{ number_format($seguimiento->libro->precioVenta, 2) }}</p>
                    <p style="font-size:15px;line-height:1.6;margin:0">Las existencias son limitadas. Su solicitud {{ $seguimiento->codigoSolicitud }} queda marcada como notificada.</p>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
