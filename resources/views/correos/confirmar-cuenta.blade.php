@extends('correos.base')
@section('asunto', 'Confirme su cuenta')
@section('previa', 'Un clic confirma su correo y le deja dentro del catálogo.')
@section('contenido')
    @php $primerNombre = \Illuminate\Support\Str::before($usuario->name.' ', ' '); @endphp
    <h1 style="font-family:Georgia,'Times New Roman',serif;font-size:26px;line-height:1.25;margin:0 0 12px;color:#386641">{{ $primerNombre }}, solo falta un paso</h1>
    <p style="font-size:15px;line-height:1.6;margin:0 0 22px">Confirme que este correo es suyo. Al pulsar el botón entrará al catálogo con su sesión ya iniciada.</p>
    @include('correos._boton', ['url' => $enlace, 'texto' => 'Confirmar y entrar'])

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F4F7E8;border:1px solid #DCE8B4;border-radius:12px;margin:0 0 24px">
        <tr>
            @if ($rutaFoto)
                <td width="84" valign="top" style="padding:16px 0 16px 16px"><img src="{{ $message->embed($rutaFoto) }}" alt="Su foto de perfil" width="68" height="68" style="display:block;width:68px;height:68px;border-radius:34px;border:3px solid #DCE8B4;object-fit:cover"></td>
            @endif
            <td valign="top" style="padding:16px;font-size:14px;line-height:1.7">
                <span style="display:block;font-size:11px;letter-spacing:1px;font-weight:bold;color:#8a6a4f">SU CUENTA</span>
                <strong style="font-size:16px">{{ $usuario->name }}</strong><br>
                Usuario: {{ $usuario->email }}<br>
                @if ($usuario->telefono)Teléfono: {{ $usuario->telefono }}<br>@endif
                Contraseña: la que eligió al registrarse
            </td>
        </tr>
    </table>

    <p style="font-family:Georgia,'Times New Roman',serif;font-size:17px;font-weight:bold;color:#386641;margin:0 0 10px">Con su cuenta confirmada podrá</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 22px;font-size:14px;line-height:1.5">
        @foreach ([
            ['Comprar libros impresos', 'Con entrega en su dirección y pago con tarjeta o en efectivo.'],
            ['Leer ediciones digitales', 'Quedan en su biblioteca y la lectura sigue donde la dejó.'],
            ['Guardar y esperar libros', 'Marque favoritos y reciba un correo cuando vuelva uno agotado.'],
        ] as [$titulo, $detalle])
            <tr>
                <td width="18" valign="top" style="padding:4px 0;color:#A7C957;font-size:18px;line-height:1.2">&#9679;</td>
                <td style="padding:4px 0 8px"><strong>{{ $titulo }}</strong><br><span style="color:#4f5f52">{{ $detalle }}</span></td>
            </tr>
        @endforeach
    </table>

    <p style="font-size:13px;line-height:1.6;color:#4f5f52;margin:0 0 14px;padding-top:14px;border-top:1px solid #DCE8B4">El enlace vence en 60 minutos y sirve una sola vez. No lo reenvíe: abre su cuenta. Nunca le pediremos ni le enviaremos su contraseña por correo.</p>
    <p style="font-size:12px;color:#6b7a6d;margin:0;word-break:break-all">Si el botón no funciona, copie esta dirección en su navegador:<br><a href="{{ $enlace }}" style="color:#386641">{{ $enlace }}</a></p>
@endsection
