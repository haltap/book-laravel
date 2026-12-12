<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Datos y retratos de los autores reales del catálogo.
 *
 *   php artisan db:seed --class=AutoresDatosSeeder
 *
 * Es repetible. Los retratos se toman de storage/app/private/autores/<archivo> si existen (solo
 * se usaron imágenes de dominio público o con licencia libre de Wikimedia Commons; en las que
 * exigen atribución, el crédito queda al final de la biografía). Los autores de ejemplo del
 * catálogo (sin obra real) no se tocan. Solo se escriben años de nacimiento comprobados.
 */
class AutoresDatosSeeder extends Seeder
{
    /** nombre => [nacionalidad, año de nacimiento|null, biografía, archivo del retrato|null]. */
    public const AUTORES = [
        'Ramón Amaya Amador' => ['Hondureña', 1916, 'Novelista y periodista nacido en Olanchito. Su novela «Prisión verde» (1945) retrata la vida de los trabajadores de las bananeras y es una de las obras centrales de la literatura hondureña. Murió en 1966.', null],
        'Lucila Gamero de Medina' => ['Hondureña', 1873, 'Novelista nacida en Danlí. Con «Blanca Olmedo» (1903) se considera la primera novelista de Honduras. Su obra mezcla el romance con la crítica social de su época. Falleció en 1964.', 'lucila-gamero-de-medina.jpg'],
        'Froylán Turcios' => ['Hondureña', 1874, 'Escritor, poeta y periodista nacido en Juticalpa. Impulsó revistas literarias y fue una de las figuras del modernismo en Centroamérica. Murió en 1943.', 'froylan-turcios.jpg'],
        'Clementina Suárez' => ['Hondureña', 1902, 'Poetisa nacida en Juticalpa, pionera de la poesía moderna escrita por mujeres en Honduras. Su voz libre y apasionada marcó a varias generaciones de escritores. Murió en 1991.', null],
        'Josh Reynolds' => [null, null, 'Escritor de ficción especulativa que publica novelas y relatos de Warhammer en Black Library, el sello literario de Games Workshop.', null],
        'Chris Wraight' => [null, null, 'Escritor de novelas y relatos de Warhammer en Black Library, el sello literario de Games Workshop.', null],
        'Gav Thorpe' => [null, null, 'Escritor y diseñador de juegos que trabajó en Games Workshop; ha publicado numerosas novelas y relatos de los universos de Warhammer en Black Library.', null],
        'Guy Haley' => [null, null, 'Escritor de ciencia ficción y fantasía. Ha publicado novelas de Warhammer en Black Library, entre ellas varios títulos de la saga «El Fin de los Tiempos».', null],
        'C. S. Lewis' => ['Británica', 1898, 'Escritor, profesor y teólogo nacido en Belfast. Es autor de «Las crónicas de Narnia», una de las series de fantasía más queridas, además de ensayos y novelas. Murió en 1963.', 'c-s-lewis.jpg'],
        'Tatsuki Fujimoto' => [null, 1992, 'Mangaka japonés conocido por «Fire Punch» y «Chainsaw Man», una serie de acción y humor negro que lo consolidó como una de las voces más originales del manga actual.', null],
        'Kotoyama' => [null, null, 'Mangaka japonés autor de «Dagashi Kashi» y de «Call of the Night» (Yofukashi no Uta), una historia sobre el insomnio y la vida nocturna.', null],
        'Kaiu Shirai' => [null, null, 'Guionista japonés de manga, autor del argumento de «The Promised Neverland», dibujada por Posuka Demizu.', null],
        'Posuka Demizu' => [null, null, 'Ilustradora y mangaka japonesa, dibujante de «The Promised Neverland» sobre guion de Kaiu Shirai.', null],
        'Atsushi Ohkubo' => [null, null, 'Mangaka japonés creador de «Soul Eater» y «Fire Force», series de acción y fantasía oscura con un estilo visual muy reconocible.', null],
        'Yoshiyuki Sadamoto' => [null, 1962, 'Diseñador de personajes, animador y mangaka japonés. Es el diseñador original de «Neon Genesis Evangelion» y autor de su versión en manga.', 'yoshiyuki-sadamoto.jpg'],
        'Taizan5' => [null, null, 'Mangaka japonés autor de «El pecado original de Takopi», un drama psicológico en dos tomos sobre la infancia y las consecuencias de callar.', null],
        'Sui Ishida' => [null, 1986, 'Mangaka japonés creador de «Tokyo Ghoul» y su continuación «Tokyo Ghoul:re», además de «Choujin X».', null],
        'J. K. Rowling' => ['Británica', 1965, 'Novelista británica, autora de la saga «Harry Potter», una de las series de fantasía más leídas del mundo. Foto: Daniel Ogren, licencia CC BY 2.0 (Wikimedia Commons).', 'j-k-rowling.jpg'],
        'Rick Riordan' => ['Estadounidense', 1964, 'Escritor estadounidense, antiguo profesor, autor de la serie «Percy Jackson y los dioses del Olimpo», que acerca la mitología griega a los lectores jóvenes. Foto: Rhododendrites, licencia CC BY-SA 4.0 (Wikimedia Commons).', 'rick-riordan.jpg'],
    ];

    public function run(): void
    {
        if (! Auth::check()) {
            Auth::setUser(User::where('email', UsuarioDemoSeeder::CORREO)->firstOrFail());
        }

        foreach (self::AUTORES as $nombre => [$nacionalidad, $anio, $biografia, $retrato]) {
            $autor = Autor::where('nombreCompleto', $nombre)->first();
            if ($autor === null) {
                continue;
            }
            $autor->biografia = $biografia;
            $autor->anioNacimiento = $anio ?? $autor->anioNacimiento;
            $autor->nacionalidad = $nacionalidad ?? $autor->nacionalidad;
            if ($retrato !== null && Storage::disk('local')->exists("autores/$retrato")) {
                $autor->rutaFoto = "autores/$retrato";
            }
            $autor->save();
        }
    }
}
