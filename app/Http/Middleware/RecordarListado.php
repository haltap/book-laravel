<?php

namespace App\Http\Middleware;

use App\Support\Listado;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Guarda la URL de cada listado (*.index) que se mostró correctamente. */
class RecordarListado
{
    public function handle(Request $request, Closure $next): Response
    {
        $respuesta = $next($request);
        $ruta = (string) $request->route()?->getName();

        if ($request->isMethod('GET') && str_ends_with($ruta, '.index') && $respuesta->getStatusCode() === 200) {
            Listado::recordar(substr($ruta, 0, -strlen('.index')), $request->fullUrl());
        }

        return $respuesta;
    }
}
