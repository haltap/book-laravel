<?php

namespace App\Support;

/**
 * Genera un PDF de muestra (portada y páginas de texto) para los libros digitales
 * de la demostración, sin dependencias. Texto en WinAnsi para admitir tildes.
 */
class PdfMuestra
{
    public static function generar(string $titulo, string $categoria, int $paginas = 8): string
    {
        $contenidos = [self::portada($titulo, $categoria)];
        for ($n = 1; $n < $paginas; $n++) {
            $contenidos[] = self::pagina($titulo, $n, $paginas);
        }

        // 1 catálogo, 2 páginas, 3-4 fuentes, luego pares (página, contenido).
        $objetos = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
        ];
        $hijos = [];
        foreach ($contenidos as $i => $flujo) {
            $pagina = 5 + $i * 2;
            $hijos[] = "{$pagina} 0 R";
            $objetos[$pagina] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 420 595] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents '.($pagina + 1).' 0 R >>';
            $objetos[$pagina + 1] = '<< /Length '.strlen($flujo)." >>\nstream\n{$flujo}\nendstream";
        }
        $objetos[2] = '<< /Type /Pages /Kids ['.implode(' ', $hijos).'] /Count '.count($hijos).' >>';
        ksort($objetos);

        $pdf = "%PDF-1.4\n";
        $posiciones = [];
        foreach ($objetos as $id => $cuerpo) {
            $posiciones[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$cuerpo}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= 'xref'."\n0 ".(count($objetos) + 1)."\n0000000000 65535 f \n";
        foreach ($posiciones as $posicion) {
            $pdf .= sprintf("%010d 00000 n \n", $posicion);
        }

        return $pdf.'trailer << /Size '.(count($objetos) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }

    private static function portada(string $titulo, string $categoria): string
    {
        $flujo = "0.17 0.10 0.18 rg 0 0 420 595 re f\n0.89 0.34 0.18 rg 40 300 60 4 re f\n1 1 1 rg\n";
        $y = 380;
        foreach (self::partir($titulo, 22) as $linea) {
            $flujo .= self::texto('F1', 26, 40, $y, $linea);
            $y -= 32;
        }
        $flujo .= "0.98 0.90 0.80 rg\n".self::texto('F2', 12, 40, 270, $categoria);

        return $flujo.self::texto('F1', 11, 40, 60, 'B.O.O.K.  ·  Edición de muestra');
    }

    private static function pagina(string $titulo, int $n, int $total): string
    {
        $flujo = "0.17 0.10 0.18 rg\n".self::texto('F2', 9, 40, 560, $titulo)
            .self::texto('F1', 16, 40, 510, "Capítulo {$n}");
        $parrafo = 'Este es un ejemplar de muestra generado para la demostración del lector virtual de B.O.O.K. '
            .'El acceso a esta página se verificó en el servidor: la licencia está activa y la factura que la '
            .'originó está pagada. Cada vez que el lector se abre queda registrado el último acceso, y el '
            .'avance de lectura se guarda con la página actual y el porcentaje leído.';
        $y = 470;
        foreach ([$parrafo, $parrafo] as $bloque) {
            foreach (self::partir($bloque, 62) as $linea) {
                $flujo .= self::texto('F2', 11, 40, $y, $linea);
                $y -= 17;
            }
            $y -= 14;
        }

        return $flujo.self::texto('F2', 9, 190, 40, "{$n} / ".($total - 1));
    }

    /** @return array<int, string> */
    private static function partir(string $texto, int $ancho): array
    {
        return explode("\n", wordwrap($texto, $ancho, "\n", true));
    }

    private static function texto(string $fuente, int $tamano, int $x, int $y, string $texto): string
    {
        $win = iconv('UTF-8', 'Windows-1252//TRANSLIT', $texto) ?: $texto;
        $escapado = strtr($win, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);

        return "BT /{$fuente} {$tamano} Tf {$x} {$y} Td ({$escapado}) Tj ET\n";
    }
}
