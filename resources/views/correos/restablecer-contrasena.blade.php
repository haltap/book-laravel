@extends('correos.base')
@section('asunto', 'Restablezca su contraseña')
@section('previa', 'Elija una contraseña nueva para su cuenta de B.O.O.K.')
@section('sello', 'Solicitud de acceso')
@section('contenido')
    @php $primerNombre = \Illuminate\Support\Str::before($usuario->name.' ', ' '); @endphp
    <h1 class="titular" style="font-family:Georgia,'Times New Roman',serif;font-weight:normal;font-size:33px;line-height:1.2;margin:0 0 12px;color:#21422B">{{ $primerNombre }}, retomemos donde quedó</h1>
    <p style="font-size:15px;line-height:1.65;margin:0 0 24px;color:#3d4f40">Recibimos una solicitud para cambiar la contraseña de su cuenta.</p>

    {{-- Boleto: talón con el plazo y datos de la cuenta --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 26px">
        <tr>
            <td width="112" align="center" bgcolor="#21422B" style="width:112px;background:#21422B;border-radius:10px 0 0 10px;padding:18px 8px;color:#FFFDF6">
                <span style="display:block;font-family:Georgia,serif;font-size:40px;line-height:1">60</span>
                <span style="display:block;font-size:10px;letter-spacing:2px;color:#B9CF9C">MINUTOS</span>
            </td>
            <td bgcolor="#F2E8CF" style="background:#F2E8CF;border-left:3px dashed #FFFDF6;border-radius:0 10px 10px 0;padding:16px 20px;font-size:13px;line-height:1.7;color:#3d4f40">
                <span style="display:block;font-size:10px;font-weight:bold;letter-spacing:2px;color:#7C5A42">CUENTA</span>
                <strong style="font-size:15px;color:#21422B">{{ $usuario->email }}</strong><br>
                El enlace sirve una sola vez.
            </td>
        </tr>
    </table>

    @include('correos._boton', ['url' => $enlace, 'texto' => 'Elegir una contraseña nueva'])
    <p style="font-size:12px;line-height:1.65;color:#6b6a58;margin:0;padding-top:14px;border-top:1px dotted #C9B98F">Si usted no lo pidió, ignore este mensaje: su contraseña actual sigue siendo válida.</p>
@endsection
