<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Los formularios con barra de progreso envían con XMLHttpRequest, que seguiría la
 * redirección por su cuenta y gastaría los mensajes de la sesión. En su lugar se le
 * entrega la dirección, y es el navegador quien va.
 */
class RespuestaDeSubida
{
    public function handle(Request $request, Closure $next): Response
    {
        $respuesta = $next($request);

        if ($request->hasHeader('X-Subida') && $respuesta->isRedirection()) {
            return response()->json(['redirigir' => $respuesta->headers->get('Location')]);
        }

        return $respuesta;
    }
}
