<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Carrito y compras: solo cuentas de cliente (el personal registra órdenes en su módulo). */
class SoloCliente
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->user()?->esAdmin() ?? true, 403, 'Las compras se hacen con una cuenta de cliente.');

        return $next($request);
    }
}
