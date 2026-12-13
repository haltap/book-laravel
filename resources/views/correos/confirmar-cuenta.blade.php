@extends('correos.base')
@section('asunto', 'Confirme su cuenta')
@section('previa', 'Un clic confirma su correo y le deja dentro del catálogo.')
@section('sello', 'Falta confirmar')
@section('contenido')
    @php
        $primerNombre = \Illuminate\Support\Str::before($usuario->name.' ', ' ');
        $numero = str_pad((string) $usuario->id, 6, '0', STR_PAD_LEFT);
    @endphp
    <h1 class="titular" style="font-family:Georgia,'Times New Roman',serif;font-weight:normal;font-size:33px;line-height:1.2;margin:0 0 12px;color:#21422B">{{ $primerNombre }}, su carné de lector está casi listo</h1>
    <p style="font-size:15px;line-height:1.65;margin:0 0 24px;color:#3d4f40">Confirme que este correo es suyo. Al pulsar el botón entrará al catálogo con su sesión ya iniciada.</p>

    {{-- El carné --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#F2E8CF" style="background:#F2E8CF;border:1px solid #D8C9A0;border-radius:12px;margin:0 0 26px">
        <tr><td style="padding:12px 18px;border-bottom:1px dashed #B08968">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
                <td style="font-size:10px;font-weight:bold;letter-spacing:2px;color:#7C5A42">CARNÉ DE LECTOR</td>
                <td align="right" style="font-family:'Courier New',monospace;font-size:13px;font-weight:bold;color:#7C5A42">N.º {{ $numero }}</td>
            </tr></table>
        </td></tr>
        <tr><td style="padding:18px">
            <table role="presentation" cellpadding="0" cellspacing="0"><tr>
                <td width="88" valign="top">
                    @if ($rutaFoto)
                        <img src="{{ $message->embed($rutaFoto) }}" alt="Su foto de perfil" width="72" height="88" style="display:block;width:72px;height:88px;object-fit:cover;border:4px solid #FFFDF6;border-radius:4px">
                    @else
                        <table role="presentation" cellpadding="0" cellspacing="0"><tr><td width="72" height="88" align="center" bgcolor="#386641" style="width:72px;height:88px;background:#386641;border:4px solid #FFFDF6;border-radius:4px;font-family:Georgia,serif;font-size:36px;color:#F2E8CF">{{ mb_strtoupper(mb_substr($primerNombre, 0, 1)) }}</td></tr></table>
                    @endif
                </td>
                <td valign="top" style="font-size:13px;line-height:1.7;color:#3d4f40">
                    <span style="display:block;font-family:Georgia,'Times New Roman',serif;font-size:20px;line-height:1.3;color:#21422B">{{ $usuario->name }}</span>
                    {{ $usuario->email }}<br>
                    @if ($usuario->telefono)Tel. {{ $usuario->telefono }}<br>@endif
                    <span style="color:#7C5A42">Contraseña: la que eligió al registrarse</span>
                </td>
            </tr></table>
            <table role="presentation" cellpadding="0" cellspacing="0" style="margin-top:14px" aria-hidden="true"><tr>
                @foreach (str_split('2113121131221112312113211212311122131121') as $i => $ancho)
                    <td width="{{ (int) $ancho }}" height="26" @if ($i % 2 === 0) bgcolor="#21422B" @endif style="width:{{ $ancho }}px;height:26px;font-size:0;line-height:0;@if ($i % 2 === 0)background:#21422B @endif">&nbsp;</td>
                @endforeach
            </tr></table>
        </td></tr>
    </table>

    @include('correos._boton', ['url' => $enlace, 'texto' => 'Confirmar y entrar'])

    {{-- Índice --}}
    <p style="font-size:11px;font-weight:bold;letter-spacing:3px;color:#7C5A42;margin:6px 0 6px">LO QUE ABRE SU CARNÉ</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 22px">
        @foreach ([
            ['I', 'Comprar libros impresos', 'Con entrega en su dirección y pago con tarjeta o en efectivo.'],
            ['II', 'Leer ediciones digitales', 'Quedan en su biblioteca y la lectura sigue donde la dejó.'],
            ['III', 'Favoritos y lista de deseados', 'Marque sus favoritos y reciba un correo cuando vuelva un libro agotado que desea.'],
        ] as [$capitulo, $titulo, $detalle])
            <tr>
                <td width="44" valign="top" style="padding:14px 0;border-bottom:1px dotted #C9B98F;font-family:Georgia,serif;font-size:22px;color:#B85C3E">{{ $capitulo }}</td>
                <td style="padding:14px 0;border-bottom:1px dotted #C9B98F;font-size:14px;line-height:1.55">
                    <span style="font-family:Georgia,'Times New Roman',serif;font-size:17px;color:#21422B">{{ $titulo }}</span><br>
                    <span style="color:#5b6a5d">{{ $detalle }}</span>
                </td>
            </tr>
        @endforeach
    </table>

    <p style="font-size:12px;line-height:1.65;color:#6b6a58;margin:0">El enlace vence en 60 minutos y sirve una sola vez. No lo reenvíe: abre su cuenta. Nunca le pediremos ni le enviaremos su contraseña por correo.</p>
@endsection
