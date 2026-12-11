<?php

namespace App\Support;

/**
 * Último listado visitado de cada módulo (con búsqueda, filtros y página), para
 * volver a él desde el detalle o el formulario sin perder los criterios.
 */
class Listado
{
    public static function recordar(string $modulo, string $url): void
    {
        session(["listado.{$modulo}" => $url]);
    }

    public static function url(string $modulo): string
    {
        return session("listado.{$modulo}") ?? route("{$modulo}.index");
    }

    /** Igual que url() pero en la página 1: tras eliminar, la última puede quedar vacía. */
    public static function primeraPagina(string $modulo): string
    {
        $url = self::url($modulo);
        [$base, $consulta] = array_pad(explode('?', $url, 2), 2, '');
        parse_str($consulta, $parametros);
        unset($parametros['page']);

        return $parametros === [] ? $base : $base.'?'.http_build_query($parametros);
    }
}
