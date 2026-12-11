<?php

namespace App\Console\Commands;

use App\Models\Libro;
use App\Services\MiniaturaPortada;
use Illuminate\Console\Command;

class GenerarMiniaturas extends Command
{
    protected $signature = 'portadas:miniaturas {--forzar : Regenera también las que ya existen}';

    protected $description = 'Genera las miniaturas de las portadas ya cargadas';

    public function handle(MiniaturaPortada $miniaturas): int
    {
        $hechas = 0;
        $fallidas = 0;
        Libro::whereNotNull('rutaPortada')->each(function (Libro $libro) use ($miniaturas, &$hechas, &$fallidas) {
            $resultado = $this->option('forzar') ? $miniaturas->generar($libro->rutaPortada) : $miniaturas->de($libro->rutaPortada);
            $resultado ? $hechas++ : $fallidas++;
        });

        $this->info("Miniaturas listas: {$hechas}. No se pudieron leer: {$fallidas}.");

        return self::SUCCESS;
    }
}
