<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\FormatoLibro;
use App\Models\Categoria;
use App\Models\Etiqueta;
use App\Models\Libro;
use App\Models\User;
use App\Services\MiniaturaPortada;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Tomos físicos de cinco sagas de manga, agrupados por saga y número de tomo.
 *
 *   php artisan db:seed --class=TomosFisicosSeeder
 *
 * Es repetible: cada tomo se identifica por su ISBN, así que no duplica registros. Las portadas
 * se toman de storage/app/private/portadas/<ISBN>.jpg si el archivo existe; si no, el tomo usa la
 * portada ilustrada con la paleta y se puede subir la imagen después desde Libros → Editar.
 * Años y páginas salen de los registros públicos de cada edición; el resumen es propio.
 */
class TomosFisicosSeeder extends Seeder
{
    /** Cada saga: [autores, editorial, edad, etiquetas, resumen, [tomo => [ISBN-13, año, páginas]]]. */
    public const SAGAS = [
        'Chainsaw Man' => [
            'edad' => 18,
            'etiquetas' => 'Acción, Sobrenatural, Terror, Comedia negra',
            'autores' => ['Tatsuki Fujimoto'],
            'editorial' => 'VIZ Media',
            'resumen' => 'Denji es un joven endeudado que sobrevive cazando demonios junto a Pochita, su compañero motosierra. Tras una traición, ambos se fusionan y nace un héroe que no encaja en ningún bando. Acción cruda, humor negro y una trama que no deja de sorprender.',
            'precio' => 295,
            'tomos' => [1 => ['9781974709939', 2020, 192], 2 => ['9781974709946', 2020, 192], 3 => ['9781974709953', 2021, 192], 4 => ['9781974717279', 2021, 192], 5 => ['9781974719228', 2021, 200]],
        ],
        'Call of the Night' => [
            'edad' => 16,
            'etiquetas' => 'Romance, Vampiros, Vida nocturna, Serie en curso',
            'autores' => ['Kotoyama'],
            'editorial' => 'VIZ Media',
            'resumen' => 'Ko Yamori ya no puede dormir y empieza a vagar por las calles de madrugada, donde conoce a Nazuna, una vampira que le enseña que la noche también es un refugio. Una historia íntima sobre el insomnio, la libertad y las amistades que nacen después de la medianoche.',
            'precio' => 280,
            'tomos' => [1 => ['9781974720514', 2021, 192], 2 => ['9781974720576', 2021, 192], 3 => ['9781974720804', 2021, 192], 4 => ['9781974723041', 2021, 192], 5 => ['9781974724086', 2022, 192]],
        ],
        'The Promised Neverland' => [
            'edad' => 16,
            'etiquetas' => 'Suspenso, Misterio, Psicológico, Fantasía oscura, Serie completa',
            'autores' => ['Kaiu Shirai', 'Posuka Demizu'],
            'editorial' => 'VIZ Media',
            'resumen' => 'En el orfanato Grace Field los niños viven felices bajo el cuidado de «Mamá», hasta que Emma y Norman descubren el verdadero destino que les espera. Para escapar deberán engañar a quien más confían. Suspenso psicológico, estrategia y una fuga a contrarreloj.',
            'precio' => 285,
            'tomos' => [1 => ['9781421597126', 2017, 192], 2 => ['9781421597133', 2018, 192], 3 => ['9781421597140', 2018, 192], 4 => ['9781421597157', 2018, 192], 5 => ['9781421597164', 2018, 192]],
        ],
        'Soul Eater' => [
            'edad' => 16,
            'etiquetas' => 'Acción, Fantasía oscura, Comedia, Serie completa',
            'autores' => ['Atsushi Ohkubo'],
            'editorial' => 'Yen Press',
            'resumen' => 'En la Academia Shibusen, los «meister» luchan junto a armas que pueden transformarse en humanos. Maka y su guadaña Soul buscan reunir 99 almas de demonios y una de bruja para forjar una «guadaña de la muerte». Aventura oscura, estilizada y llena de humor.',
            'precio' => 310,
            'tomos' => [1 => ['9780759530010', 2014, 224], 2 => ['9780759530485', 2010, 224], 3 => ['9780759530645', 2010, 224], 4 => ['9780759531277', 2010, 224]],
        ],
        'Neon Genesis Evangelion' => [
            'edad' => 16,
            'etiquetas' => 'Mecha, Ciencia ficción, Psicológico, Drama, Serie completa',
            'autores' => ['Yoshiyuki Sadamoto'],
            'editorial' => 'VIZ Media',
            'resumen' => 'En un mundo amenazado por seres llamados Ángeles, Shinji Ikari, un adolescente reservado, debe pilotar el Evangelion 01 para proteger Tokio-3. La versión en manga de la obra clásica, dibujada por su diseñador original, con un enfoque más íntimo sobre sus personajes.',
            'precio' => 325,
            'tomos' => [1 => ['9781591164005', 2004, 192], 4 => ['9781591164029', 2004, 192], 5 => ['9781591164036', 2004, 192], 6 => ['9781591164043', 2004, 181], 7 => ['9781591164050', 2004, 200]],
        ],
        'El pecado original de Takopi' => [
            'autores' => ['Taizan5'],
            'editorial' => 'Distrito Manga',
            'edad' => 16,
            'etiquetas' => 'Drama, Suspenso, Psicológico, Venganza, Serie completa',
            'resumen' => 'Takopi aterriza en la Tierra desde el planeta Happy con una misión: esparcir la felicidad. Allí recibe la ayuda de una niña terrible, Shizuka, y descubre que hacer feliz a alguien puede ser mucho más difícil, y más oscuro, de lo que imaginaba. Un drama psicológico sobre la infancia y las consecuencias de lo que callamos.',
            'precio' => 300,
            // Edición en español de Distrito Manga (2 tomos); páginas aproximadas, ajústelas con la edición en mano.
            'tomos' => [1 => ['9788419412447', 2022, 216], 2 => ['9788419412454', 2022, 200]],
        ],
    ];

    public function run(): void
    {
        if (! Auth::check()) {
            Auth::setUser(User::where('email', UsuarioDemoSeeder::CORREO)->firstOrFail());
        }

        DB::transaction(function () {
            $formato = FormatoLibro::idDe('FISICO');
            $categoria = Categoria::firstOrCreate(
                ['codigo' => 'CAT-MAN'],
                ['nombre' => 'Manga y cómic', 'descripcion' => 'Tomos de manga y novela gráfica', 'seccionTienda' => 'Pasillo G', 'estadoRegistroId' => EstadoRegistro::idDe(EstadoRegistro::ACTIVO)],
            );

            foreach (self::SAGAS as $saga => $datos) {
                $autores = collect($datos['autores'])->map(fn (string $n) => Autor::firstOrCreate(['nombreCompleto' => $n], ['nacionalidad' => 'Japonesa']));

                foreach ($datos['tomos'] as $numero => [$isbn, $anio, $paginas]) {
                    $libro = Libro::firstOrNew(['isbn' => $isbn]);
                    $nuevo = ! $libro->exists;
                    $libro->fill([
                        'titulo' => "$saga, tomo $numero",
                        'sinopsis' => $datos['resumen'],
                        'categoriaId' => $categoria->categoriaId,
                        'formatoLibroId' => $formato,
                        'precioVenta' => $datos['precio'],
                        'editorial' => $datos['editorial'],
                        'anioPublicacion' => $anio,
                        'paginas' => $paginas,
                        'saga' => $saga,
                        'numeroTomo' => $numero,
                        'clasificacionEdad' => $datos['edad'],
                    ]);
                    if ($nuevo) {
                        $libro->existenciasFisicas = 4 + (($numero * 3) % 7); // 4 a 10 ejemplares iniciales
                    }
                    $ruta = "portadas/$isbn.jpg";
                    if (Storage::disk('local')->exists($ruta)) {
                        $libro->rutaPortada = $ruta;
                        app(MiniaturaPortada::class)->generar($ruta);
                    }
                    $libro->save();

                    $etiquetas = collect(explode(',', $datos['etiquetas']))->map(fn ($n) => trim($n))->filter()
                        ->map(fn (string $n) => Etiqueta::firstOrCreate(['nombre' => $n])->etiquetaId);
                    $libro->etiquetas()->sync($etiquetas->all());

                    $libro->autores()->sync($autores->mapWithKeys(fn (Autor $a, int $i) => [$a->autorId => ['ordenAutoria' => $i + 1]])->all());
                }
            }
        });
    }
}
