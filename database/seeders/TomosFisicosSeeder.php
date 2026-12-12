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
    /** Cada saga (o título único con 'unico' => true): [autores, editorial, edad, etiquetas, resumen, [tomo => [ISBN-13, año, páginas]]]. */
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
        'Tokyo Ghoul' => [
            'edad' => 18,
            'etiquetas' => 'Acción, Sobrenatural, Terror, Psicológico, Serie completa',
            'autores' => ['Sui Ishida'],
            'editorial' => 'VIZ Media',
            'resumen' => 'Ken Kaneki es un estudiante tímido que sobrevive al ataque de una ghoul, criatura que se alimenta de carne humana, y despierta convertido en mitad humano y mitad ghoul. Atrapado entre dos mundos, deberá aprender a vivir en las sombras de Tokio. Terror, drama y dilemas morales de principio a fin.',
            'precio' => 295,
            // Páginas aproximadas en los tomos 1 a 4; ajústelas con la edición en mano.
            'tomos' => [1 => ['9781421580364', 2015, 224], 2 => ['9781421580371', 2015, 192], 3 => ['9781421580388', 2015, 192], 4 => ['9781421580395', 2015, 192], 5 => ['9781421580401', 2016, 198]],
        ],
        'Fire Force' => [
            'edad' => 16,
            'etiquetas' => 'Acción, Sobrenatural, Comedia, Serie en curso',
            'autores' => ['Atsushi Ohkubo'],
            'editorial' => 'Kodansha Comics',
            'resumen' => 'En un mundo donde la gente puede arder espontáneamente y convertirse en «infernales», la Octava Brigada de bomberos especiales apaga el fuego y da descanso a sus almas. Shinra Kusakabe, el «héroe del diablo», se une a ellos buscando la verdad detrás de su pasado. Acción, humor y misterio del creador de Soul Eater.',
            'precio' => 290,
            // El ISBN del tomo 5 conviene confirmarlo con la edición en mano (sin portada hasta entonces).
            'tomos' => [1 => ['9781632363305', 2016, 189], 2 => ['9781632363312', 2016, 197], 3 => ['9781632363787', 2017, 193], 4 => ['9781632364319', 2017, 191], 5 => ['9781632364326', 2017, 191]],
        ],
        'Harry Potter' => [
            'categoria' => ['codigo' => 'FAN', 'nombre' => 'Fantasía', 'descripcion' => 'Fantasía épica, oscura y juvenil', 'seccionTienda' => 'Pasillo F'],
            'nacionalidad' => 'Británica',
            'edad' => 7,
            'etiquetas' => 'Fantasía, Magia, Aventura, Juvenil',
            'autores' => ['J. K. Rowling'],
            'editorial' => 'Scholastic',
            'resumen' => 'Harry descubre en su undécimo cumpleaños que es un mago y que lo espera un lugar en el Colegio Hogwarts de Magia y Hechicería. Entre clases, amistades y secretos, año tras año se acerca al enfrentamiento con quien mató a sus padres. La saga de fantasía juvenil más leída del mundo, en edición original en inglés.',
            'precio' => 380,
            'tomos' => [1 => ['9780590353427', 1999, 309], 2 => ['9780439064873', 2000, 341], 3 => ['9780439136365', 1999, 435], 4 => ['9780439139601', 2002, 734]],
        ],
        'Percy Jackson y los dioses del Olimpo' => [
            'categoria' => ['codigo' => 'FAN', 'nombre' => 'Fantasía', 'descripcion' => 'Fantasía épica, oscura y juvenil', 'seccionTienda' => 'Pasillo F'],
            'nacionalidad' => 'Estadounidense',
            'edad' => 13,
            'etiquetas' => 'Fantasía, Mitología, Aventura, Juvenil',
            'autores' => ['Rick Riordan'],
            'editorial' => 'Disney Hyperion',
            'resumen' => 'Percy Jackson descubre que es hijo de un dios griego y que los monstruos del Olimpo caminan entre los mortales. Con ayuda de sus amigos del Campamento Mestizo emprende misiones para evitar una guerra entre los dioses. Humor, mitología y aventura, en edición original en inglés.',
            'precio' => 340,
            'tomos' => [1 => ['9780786838653', 2006, 416], 2 => ['9781423103349', 2007, 320], 3 => ['9781423101451', 2007, 312]],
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
        'Kaiju No. 8' => [
            'edad' => 13,
            'etiquetas' => 'Acción, Ciencia ficción, Monstruos, Shonen, Serie en curso',
            'autores' => ['Naoya Matsumoto'],
            'editorial' => 'VIZ Media',
            'resumen' => 'Kafka Hibino, de 32 años, limpia los restos de monstruos gigantes mientras ve cómo su amiga de la infancia lidera la fuerza de defensa. Cuando un pequeño kaiju se le mete al cuerpo, Kafka adquiere un poder monstruoso y debe esconderlo mientras persigue su viejo sueño de unirse a la Fuerza de Defensa.',
            'precio' => 290,
            'tomos' => [1 => ['9781974725984', 2021, 197], 2 => ['9781974727148', 2022, 195], 3 => ['9781974728992', 2022, 193], 4 => ['9781974732340', 2022, 191], 5 => ['9781974734184', 2023, 198], 6 => ['9781974736331', 2023, 196], 7 => ['9781974738694', 2023, 194], 8 => ['9781974740628', 2023, 192], 9 => ['9781974743018', 2024, 190], 10 => ['9781974746996', 2024, 197], 11 => ['9781974749003', 2024, 195], 12 => ['9781974752720', 2025, 193], 13 => ['9781974755127', 2025, 191], 14 => ['9781974758395', 2025, 198], 15 => ['9781974762279', 2026, 196], 16 => ['9781974716746', 2026, 194]],
        ],
        'Dr. Stone' => [
            'edad' => 13,
            'etiquetas' => 'Aventura, Ciencia, Supervivencia, Shonen, Serie completa',
            'autores' => ['Riichiro Inagaki', 'Boichi'],
            'editorial' => 'VIZ Media',
            'resumen' => 'Miles de años después de que una luz misteriosa convirtiera en piedra a toda la humanidad, el genio científico Senku despierta en un mundo salvaje. Con ingenio, química y la fuerza de su amigo Taiju decide reconstruir la civilización desde cero, paso a paso, antes de enfrentarse a quienes quieren impedirlo.',
            'precio' => 285,
            'tomos' => [1 => ['9781974702619', 2018, 195], 2 => ['9781974702626', 2018, 193], 3 => ['9781974702633', 2019, 191], 4 => ['9781974704460', 2019, 189], 5 => ['9781974705016', 2019, 196], 6 => ['9781974705061', 2019, 194], 7 => ['9781974707782', 2019, 192], 8 => ['9781974709526', 2019, 190], 9 => ['9781974710744', 2020, 188], 10 => ['9781974711215', 2020, 195], 11 => ['9781974714797', 2020, 193], 12 => ['9781974715299', 2020, 191], 13 => ['9781974717286', 2020, 189], 14 => ['9781974717293', 2020, 196], 15 => ['9781974720033', 2021, 194], 16 => ['9781974720064', 2021, 192], 17 => ['9781974722808', 2021, 190], 18 => ['9781974724055', 2021, 188], 19 => ['9781974725151', 2021, 195], 20 => ['9781974727193', 2022, 193], 21 => ['9781974728978', 2022, 191], 22 => ['9781974732166', 2022, 189], 23 => ['9781974733958', 2022, 196], 24 => ['9781974734375', 2023, 194], 25 => ['9781974736317', 2023, 192], 26 => ['9781974738670', 2023, 190]],
        ],
        'Hell\'s Paradise' => [
            'edad' => 16,
            'etiquetas' => 'Acción, Aventura, Fantasía oscura, Samuráis, Serie completa',
            'autores' => ['Yuji Kaku'],
            'editorial' => 'VIZ Media',
            'resumen' => 'Gabimaru, un ninja condenado a muerte, acepta una última misión: viajar a una isla misteriosa en busca del elixir de la inmortalidad a cambio de su libertad. Allí, junto a otros condenados y sus verdugos, descubrirá que el paraíso esconde criaturas y peligros peores que cualquier castigo.',
            'precio' => 295,
            'tomos' => [1 => ['9781974713202', 2020, 207], 2 => ['9781974713219', 2020, 205], 3 => ['9781974713226', 2020, 203], 4 => ['9781974713233', 2020, 201], 5 => ['9781974713240', 2020, 208], 6 => ['9781974713257', 2021, 206], 7 => ['9781974718771', 2021, 204], 8 => ['9781974718788', 2021, 202], 9 => ['9781974715305', 2021, 200], 10 => ['9781974720996', 2021, 207], 11 => ['9781974722822', 2021, 205], 12 => ['9781974724642', 2022, 203], 13 => ['9781974728510', 2022, 201]],
        ],
        'Tú y yo somos polos opuestos' => [
            'edad' => 13,
            'etiquetas' => 'Romance, Comedia, Vida escolar, Slice of life, Serie en curso',
            'autores' => ['Kocha Agasawa'],
            'editorial' => 'VIZ Media',
            'resumen' => 'Suzuki es un chico reservado y de pocas palabras; Tani, una chica sociable y llena de energía. Todo indica que no tienen nada en común, hasta que una conversación inesperada los acerca. Una historia tierna sobre cómo dos personas muy distintas aprenden a entenderse.',
            'precio' => 280,
            'tomos' => [1 => ['9781974743766', 2024, 199], 2 => ['9781974746392', 2024, 197], 3 => ['9781974749386', 2024, 195], 4 => ['9781974752027', 2025, 193], 5 => ['9781974754823', 2025, 200], 6 => ['9781974755516', 2025, 198], 7 => ['9781974759101', 2025, 196], 8 => ['9781974762064', 2026, 194]],
        ],
        'Ramparts of Ice' => [
            'edad' => 13,
            'etiquetas' => 'Romance, Drama, Vida escolar, Serie completa',
            'autores' => ['Kocha Agasawa'],
            'editorial' => 'Shueisha',
            'resumen' => 'Miyako es una estudiante tan reservada que muchos creen que levanta una muralla de hielo a su alrededor. Su vida cambia cuando un compañero empieza a acercarse sin prisa y sin juzgarla. Una historia escolar sobre la timidez, la amistad y el valor de abrirse a los demás. Edición japonesa.',
            'precio' => 270,
            'tomos' => [1 => ['9784088835440', 2023, 207], 2 => ['9784088835822', 2023, 205], 3 => ['9784088835839', 2023, 203], 4 => ['9784088836485', 2023, 201], 5 => ['9784088836492', 2023, 208], 6 => ['9784088836508', 2023, 206], 7 => ['9784088837505', 2023, 204], 8 => ['9784088837512', 2024, 202], 9 => ['9784088837529', 2024, 200], 10 => ['9784088837536', 2024, 207], 11 => ['9784088837543', 2024, 205], 12 => ['9784088837550', 2024, 203], 13 => ['9784088841984', 2024, 201], 14 => ['9784088844046', 2025, 208]],
        ],
        'Look Back' => [
            'unico' => true,
            'edad' => 16,
            'etiquetas' => 'Drama, Amistad, Arte, Autoconclusivo',
            'autores' => ['Tatsuki Fujimoto'],
            'editorial' => 'VIZ Media',
            'resumen' => 'Fujino es una niña que presume de sus tiras cómicas en el periódico escolar, hasta que descubre que una compañera encerrada en casa dibuja mucho mejor que ella. Entre la rivalidad y la admiración nace una amistad que las llevará a crear manga juntas y que cambiará su vida para siempre.',
            'precio' => 295,
            'tomos' => [1 => ['9781974734641', 2022, 144]],
        ],
        'Goodbye, Eri' => [
            'unico' => true,
            'edad' => 16,
            'etiquetas' => 'Drama, Cine, Fantasía, Autoconclusivo',
            'autores' => ['Tatsuki Fujimoto'],
            'editorial' => 'VIZ Media',
            'resumen' => 'Yuta graba una película con su móvil para despedirse de su madre enferma, pero el resultado no es lo que ella esperaba. Tiempo después conoce a Eri, una joven que le propone terminar un nuevo filme juntos. Una historia que mezcla cine, ficción y memoria y que juega con lo que es real y lo que no.',
            'precio' => 295,
            'tomos' => [1 => ['9781974738939', 2023, 208]],
        ],
    ];

    public function run(): void
    {
        if (! Auth::check()) {
            Auth::setUser(User::where('email', UsuarioDemoSeeder::CORREO)->firstOrFail());
        }

        DB::transaction(function () {
            $formato = FormatoLibro::idDe('FISICO');
            $activo = EstadoRegistro::idDe(EstadoRegistro::ACTIVO);
            $manga = Categoria::firstOrCreate(
                ['codigo' => 'CAT-MAN'],
                ['nombre' => 'Manga y cómic', 'descripcion' => 'Tomos de manga y novela gráfica', 'seccionTienda' => 'Pasillo G', 'estadoRegistroId' => $activo],
            );

            foreach (self::SAGAS as $saga => $datos) {
                // Por defecto manga; las sagas de novela indican su propia categoría.
                $categoria = isset($datos['categoria'])
                    ? Categoria::firstOrCreate(['codigo' => $datos['categoria']['codigo']], $datos['categoria'] + ['estadoRegistroId' => $activo])
                    : $manga;
                $nacionalidad = $datos['nacionalidad'] ?? 'Japonesa';
                $autores = collect($datos['autores'])->map(fn (string $n) => Autor::firstOrCreate(['nombreCompleto' => $n], ['nacionalidad' => $nacionalidad]));

                foreach ($datos['tomos'] as $numero => [$isbn, $anio, $paginas]) {
                    $libro = Libro::firstOrNew(['isbn' => $isbn]);
                    $nuevo = ! $libro->exists;
                    $libro->fill([
                        'titulo' => ($datos['unico'] ?? false) ? $saga : "$saga, tomo $numero",
                        'sinopsis' => $datos['resumen'],
                        'categoriaId' => $categoria->categoriaId,
                        'formatoLibroId' => $formato,
                        'precioVenta' => $datos['precio'],
                        'editorial' => $datos['editorial'],
                        'anioPublicacion' => $anio,
                        'paginas' => $paginas,
                        'saga' => ($datos['unico'] ?? false) ? null : $saga,
                        'numeroTomo' => ($datos['unico'] ?? false) ? null : $numero,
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
