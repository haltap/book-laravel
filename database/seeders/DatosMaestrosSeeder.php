<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\FormatoLibro;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\Proveedor;
use App\Models\SecuenciaDocumento;
use App\Services\NumeracionService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Catálogos de apoyo de demostración: categorías, autores, libros, clientes y
 * proveedores. Datos fijos (sin azar) para que cada ejecución sea igual.
 * Se ejecuta con un usuario autenticado (ver DatabaseSeeder) para que ModelBase
 * registre creadoPor.
 */
class DatosMaestrosSeeder extends Seeder
{
    public function run(NumeracionService $numeracion): void
    {
        $activo = EstadoRegistro::idDe(EstadoRegistro::ACTIVO);
        $inactivo = EstadoRegistro::idDe(EstadoRegistro::INACTIVO);

        // ---------- Categorías ----------
        $categorias = [];
        foreach ([
            ['NOV', 'Novela', 'Narrativa de ficción', 'Pasillo A'],
            ['TEC', 'Tecnología', 'Programación, redes y sistemas', 'Pasillo B'],
            ['HIS', 'Historia', 'Historia universal y de Honduras', 'Pasillo C'],
            ['INF', 'Infantil y juvenil', 'Lecturas para niños y jóvenes', 'Pasillo D'],
            ['POE', 'Poesía', 'Antologías y poemarios', 'Pasillo A'],
            ['CIE', 'Ciencia', 'Divulgación científica', 'Pasillo E'],
            ['DES', 'Desarrollo personal', 'Hábitos, finanzas y liderazgo', 'Pasillo E'],
            ['HON', 'Literatura hondureña', 'Autores nacionales', 'Pasillo F'],
        ] as $i => [$codigo, $nombre, $descripcion, $seccion]) {
            $categorias[$codigo] = Categoria::create([
                'codigo' => 'CAT-'.$codigo,
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'seccionTienda' => $seccion,
                'estadoRegistroId' => $codigo === 'DES' ? $inactivo : $activo,
            ]);
        }

        // ---------- Autores ----------
        $autores = [];
        foreach ([
            ['Ramón Amaya Amador', 'Hondureña'], ['Lucila Gamero de Medina', 'Hondureña'],
            ['Froylán Turcios', 'Hondureña'], ['Clementina Suárez', 'Hondureña'],
            ['Lucía Mejía Paz', 'Hondureña'], ['Carlos Turcios Reyes', 'Hondureña'],
            ['Ana Lagos Ortiz', 'Salvadoreña'], ['Diego Fuentes Mora', 'Guatemalteca'],
            ['Marta Zelaya Cruz', 'Hondureña'], ['Jorge Andino Ríos', 'Nicaragüense'],
            ['Sofía Bonilla Paz', 'Costarricense'], ['Héctor Medina Lara', 'Mexicana'],
            ['Elena Castro Vidal', 'Española'], ['Luis Ordóñez Sierra', 'Hondureña'],
        ] as [$nombre, $nacionalidad]) {
            $autores[] = Autor::create(['nombreCompleto' => $nombre, 'nacionalidad' => $nacionalidad]);
        }

        // ---------- Libros ----------
        // [título, categoría, formato, precio, existencias, índices de autores]
        $libros = [
            ['Prisión verde', 'HON', 'FISICO', 350, 12, [0]],
            ['Blanca Olmedo', 'HON', 'HIBRIDO', 320, 0, [1]],
            ['El vampiro', 'HON', 'FISICO', 280, 6, [2]],
            ['Corriente lírica', 'POE', 'HIBRIDO', 250, 4, [3]],
            ['Laravel paso a paso', 'TEC', 'HIBRIDO', 780, 0, [4, 5]],
            ['Bases de datos con MySQL', 'TEC', 'DIGITAL', 520, 0, [5]],
            ['Diseño web accesible', 'TEC', 'DIGITAL', 450, 0, [4]],
            ['Redes para principiantes', 'TEC', 'FISICO', 610, 3, [9]],
            ['Breve historia de Honduras', 'HIS', 'HIBRIDO', 410, 8, [6]],
            ['Centroamérica en el siglo XIX', 'HIS', 'FISICO', 540, 0, [7]],
            ['Crónicas de la Independencia', 'HIS', 'DIGITAL', 300, 0, [13]],
            ['El jaguar que no rugía', 'INF', 'FISICO', 180, 20, [8]],
            ['Cuentos del río Choluteca', 'INF', 'HIBRIDO', 200, 15, [8, 13]],
            ['La niña y el volcán', 'INF', 'FISICO', 190, 0, [10]],
            ['Versos de agua y sal', 'POE', 'FISICO', 230, 7, [10]],
            ['Antología del Golfo de Fonseca', 'POE', 'DIGITAL', 150, 0, [13]],
            ['El universo en un grano de arena', 'CIE', 'HIBRIDO', 480, 5, [11]],
            ['Química de la vida diaria', 'CIE', 'FISICO', 390, 9, [12]],
            ['Volcanes de Centroamérica', 'CIE', 'DIGITAL', 350, 0, [7]],
            ['Finanzas para jóvenes', 'DES', 'HIBRIDO', 300, 10, [11]],
            ['Hábitos que transforman', 'DES', 'FISICO', 280, 0, [12]],
            ['La casa de las buganvilias', 'NOV', 'FISICO', 420, 11, [9]],
            ['Lluvia sobre Tegucigalpa', 'NOV', 'HIBRIDO', 390, 2, [6]],
            ['El último tren a La Ceiba', 'NOV', 'FISICO', 360, 0, [10]],
            ['Sombras en el malecón', 'NOV', 'DIGITAL', 260, 0, [7]],
            ['Memorias de un cafetal', 'NOV', 'HIBRIDO', 410, 6, [13, 6]],
            ['Programación en PHP moderno', 'TEC', 'HIBRIDO', 690, 4, [5]],
            ['Introducción a la ciberseguridad', 'TEC', 'FISICO', 720, 0, [9, 4]],
            ['Mitos y leyendas hondureñas', 'HON', 'HIBRIDO', 270, 14, [3]],
            ['Cartas desde Amapala', 'HON', 'FISICO', 310, 5, [1]],
        ];
        // Sagas de demostración: nombre de la saga y número de tomo por título.
        $sagas = [
            'Cuentos del río Choluteca' => ['Aventuras del trópico', 1],
            'El jaguar que no rugía' => ['Aventuras del trópico', 2],
            'La niña y el volcán' => ['Aventuras del trópico', 3],
            'Programación en PHP moderno' => ['Desarrollo web con PHP', 1],
            'Laravel paso a paso' => ['Desarrollo web con PHP', 2],
            'Bases de datos con MySQL' => ['Desarrollo web con PHP', 3],
        ];
        foreach ($libros as $i => [$titulo, $categoria, $formato, $precio, $existencias, $indicesAutores]) {
            $formatoId = FormatoLibro::idDe($formato);
            $libro = Libro::create([
                // ISBN-13 de demostración (prefijo 978 + 99926 + correlativo).
                'isbn' => '97899926'.str_pad((string) ($i + 1), 5, '0', STR_PAD_LEFT),
                'titulo' => $titulo,
                'categoriaId' => $categorias[$categoria]->categoriaId,
                'formatoLibroId' => $formatoId,
                'precioVenta' => $precio,
                'existenciasFisicas' => $formato === 'DIGITAL' ? 0 : $existencias,
                // Edición impresa de demostración (solo si el formato incluye lo físico).
                'editorial' => $formato === 'DIGITAL' ? null : ['Ediciones Universitarias', 'Editorial Guaymuras', 'Casasola Editores', 'Ediciones Baktun'][$i % 4],
                'anioPublicacion' => $formato === 'DIGITAL' ? null : 1990 + ($i * 7) % 35,
                'paginas' => $formato === 'DIGITAL' ? null : 120 + ($i * 37) % 360,
                'saga' => $sagas[$titulo][0] ?? null,
                'numeroTomo' => $sagas[$titulo][1] ?? null,
                'rutaArchivoDigital' => $formato === 'FISICO' ? null : 'libros/'.Str::slug($titulo).'.pdf',
            ]);
            foreach ($indicesAutores as $orden => $indice) {
                $libro->autores()->attach($autores[$indice]->autorId, ['ordenAutoria' => $orden + 1]);
            }
        }

        // ---------- Clientes ----------
        $nombres = ['Carla', 'Mario', 'Lucía', 'José', 'Andrea', 'Luis', 'Daniela', 'Óscar', 'Gabriela', 'Kevin',
            'Paola', 'Fernando', 'Valeria', 'Ricardo', 'Sofía', 'Javier', 'Mariela', 'Allan', 'Karen', 'Erick',
            'Nicole', 'Roberto', 'Alejandra', 'Josué', 'Fátima'];
        $apellidos = ['Rivera', 'Cruz', 'Martínez', 'López', 'Hernández', 'Mejía', 'Flores', 'Reyes', 'Zelaya', 'Castillo',
            'Ortiz', 'Pineda', 'Aguilar', 'Matute', 'Sánchez', 'Banegas', 'Ramos', 'Ponce', 'Valladares', 'Ordóñez',
            'Carranza', 'Molina', 'Funes', 'Paz', 'Andino'];
        $ciudades = ['Choluteca', 'Tegucigalpa', 'San Pedro Sula', 'La Ceiba', 'Comayagua', 'Danlí', 'San Lorenzo'];
        foreach ($nombres as $i => $nombre) {
            $apellido = $apellidos[$i];
            $apellido2 = $apellidos[($i + 7) % count($apellidos)];
            DB::transaction(fn () => Cliente::create([
                'codigo' => $numeracion->siguiente(SecuenciaDocumento::CLIENTES),
                'nombreCompleto' => "{$nombre} {$apellido} {$apellido2}",
                // DNI de demostración: 0601 (Choluteca) + año + correlativo.
                'rtnIdentidad' => $i % 5 === 4 ? null : '0601'.(1980 + $i).str_pad((string) ($i + 1), 5, '0', STR_PAD_LEFT),
                'correo' => Str::lower(Str::ascii($nombre.'.'.$apellido)).($i + 1).'@correo.test',
                'telefono' => sprintf('9%03d-%04d', 100 + $i * 13, 1000 + $i * 37),
                'direccionEnvio' => 'Barrio '.$apellido2.', '.$ciudades[$i % count($ciudades)],
                'estadoRegistroId' => $i % 8 === 7 ? $inactivo : $activo,
            ]));
        }

        // ---------- Proveedores ----------
        foreach ([
            ['Distribuidora Editorial Centroamericana', '08019001234567', 'María Zelaya', '2234-5678', 'ventas@dec.test'],
            ['Librería Mayorista del Sur', '06019009876543', 'José Andino', '2780-1122', 'pedidos@lms.test'],
            ['Ediciones Guaymuras Distribución', '08019005550101', 'Karla Pineda', '2236-0001', 'contacto@edg.test'],
            ['Importadora de Libros del Caribe', '01019004440202', 'Allan Castillo', '2443-2200', 'compras@ilc.test'],
            ['Papelería y Libros Pacífico', '06019003330303', 'Rosa Matute', '2782-4500', 'info@plp.test'],
            ['Editorial Universitaria Regional', '08019002220404', 'Hugo Ramos', '2232-8080', 'editorial@eur.test'],
        ] as $i => [$razonSocial, $rtn, $contacto, $telefono, $correo]) {
            Proveedor::create([
                'codigo' => 'PRV-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'razonSocial' => $razonSocial,
                'rtn' => $rtn,
                'nombreContacto' => $contacto,
                'telefono' => $telefono,
                'correo' => $correo,
                'estadoRegistroId' => $i === 4 ? $inactivo : $activo,
            ]);
        }
    }
}
