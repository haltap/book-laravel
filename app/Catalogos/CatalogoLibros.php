<?php

namespace App\Catalogos;

use App\Models\Autor;
use App\Models\Catalogos\FormatoLibro;
use App\Models\Categoria;
use App\Models\DetalleOrdenVenta;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Las existencias solo se capturan al crear: después cambian con las órdenes y la
 * reposición de inventario (que además avisa a la lista de espera).
 */
class CatalogoLibros extends Catalogo
{
    public function clave(): string
    {
        return 'libros';
    }

    public function titulo(): string
    {
        return 'Libros';
    }

    public function singular(): string
    {
        return 'libro';
    }

    public function nombre(Model $registro): string
    {
        return $registro->titulo;
    }

    public function consulta(): Builder
    {
        return Libro::with(['categoria', 'formato', 'autores']);
    }

    public function buscar(Builder $consulta, string $texto): void
    {
        $consulta->where(fn (Builder $w) => $w->where('titulo', 'like', "%{$texto}%")->orWhere('isbn', 'like', "%{$texto}%")
            ->orWhereHas('autores', fn (Builder $a) => $a->where('nombreCompleto', 'like', "%{$texto}%")));
    }

    public function ayudaBusqueda(): string
    {
        return 'Título, ISBN o autor';
    }

    public function orden(): string
    {
        return 'titulo';
    }

    public function filtros(): array
    {
        return [
            'categoria' => [
                'etiqueta' => 'Categoría',
                'opciones' => Categoria::orderBy('nombre')->pluck('nombre', 'categoriaId')->all(),
                'aplicar' => fn (Builder $q, string $id) => $q->where('categoriaId', $id),
            ],
            'formato' => [
                'etiqueta' => 'Formato',
                'opciones' => FormatoLibro::activos()->pluck('nombre', 'codigo')->all(),
                'aplicar' => fn (Builder $q, string $codigo) => $q->where('formatoLibroId', FormatoLibro::idDe($codigo)),
            ],
            'disponibilidad' => [
                'etiqueta' => 'Disponibilidad',
                'opciones' => [Libro::DISPONIBLE => 'Disponible', Libro::AGOTADO => 'Agotado'],
                'aplicar' => function (Builder $q, string $valor) {
                    $agotado = fn (Builder $w) => $w->where('existenciasFisicas', 0)
                        ->whereHas('formato', fn (Builder $f) => $f->where('permiteFisico', true));
                    $valor === Libro::AGOTADO ? $q->where($agotado) : $q->whereNot($agotado);
                },
            ],
        ];
    }

    public function columnas(Model $registro): array
    {
        return [
            'ISBN' => $registro->isbn,
            'Título' => $registro->titulo,
            'Categoría' => $registro->categoria->nombre,
            'Formato' => $registro->formato->nombre,
            'Precio' => 'L '.number_format((float) $registro->precioVenta, 2),
            'Existencias' => $registro->textoExistencias,
        ];
    }

    public function detalle(Model $registro): array
    {
        return $this->columnas($registro) + [
            'Autores' => $registro->autores->pluck('nombreCompleto')->join(', '),
            'Sinopsis' => $registro->sinopsis ?: 'Sin sinopsis',
            'Archivo digital' => $registro->rutaArchivoDigital ? basename($registro->rutaArchivoDigital) : 'Sin archivo',
        ];
    }

    public function valor(Model $registro, string $campo): mixed
    {
        return $campo === 'autores' ? $registro->autores->pluck('autorId')->all() : parent::valor($registro, $campo);
    }

    public function preparar(array $entrada): array
    {
        if (is_string($entrada['isbn'] ?? null)) {
            $entrada['isbn'] = strtoupper(str_replace(['-', ' '], '', $entrada['isbn']));
        }

        return $entrada;
    }

    public function campos(?Model $registro): array
    {
        $campos = [
            ['nombre' => 'isbn', 'etiqueta' => 'ISBN', 'tipo' => 'text', 'requerido' => true, 'ayuda' => '10 o 13 caracteres; se aceptan guiones.'],
            ['nombre' => 'titulo', 'etiqueta' => 'Título', 'tipo' => 'text', 'requerido' => true],
            ['nombre' => 'sinopsis', 'etiqueta' => 'Sinopsis', 'tipo' => 'textarea', 'ayuda' => 'Opcional. Se muestra en la ficha y en la biblioteca digital.'],
            ['nombre' => 'categoriaId', 'etiqueta' => 'Categoría', 'tipo' => 'select', 'requerido' => true, 'opciones' => Categoria::orderBy('nombre')->pluck('nombre', 'categoriaId')->all()],
            ['nombre' => 'formatoLibroId', 'etiqueta' => 'Formato', 'tipo' => 'select', 'requerido' => true, 'opciones' => FormatoLibro::activos()->pluck('nombre', 'formatoLibroId')->all(),
                'formatos' => FormatoLibro::activos()->get()->mapWithKeys(fn (FormatoLibro $f) => [$f->formatoLibroId => ['fisico' => $f->permiteFisico, 'digital' => $f->permiteDigital]])->all()],
            ['nombre' => 'precioVenta', 'etiqueta' => 'Precio de venta (L)', 'tipo' => 'number', 'requerido' => true, 'paso' => '0.01'],
        ];
        if ($registro === null) {
            $campos[] = ['nombre' => 'existenciasFisicas', 'etiqueta' => 'Existencias iniciales', 'tipo' => 'number', 'solo' => 'fisico', 'requerido' => true, 'ayuda' => 'Ejemplares impresos que ingresan. Después se actualizan con órdenes y reposiciones.'];
        }

        return [
            ...$campos,
            ['nombre' => 'portada', 'etiqueta' => 'Portada (imagen)', 'tipo' => 'file', 'acepta' => 'image/jpeg,image/png,image/webp', 'ayuda' => 'Opcional. JPG, PNG o WebP de hasta 5 MB.'.($registro?->rutaPortada ? ' Deje vacío para conservar la actual.' : '')],
            ['nombre' => 'autores', 'etiqueta' => 'Autores', 'tipo' => 'multiple', 'requerido' => true, 'opciones' => Autor::orderBy('nombreCompleto')->pluck('nombreCompleto', 'autorId')->all(), 'ayuda' => 'Ctrl + clic para elegir varios. Si falta uno, créelo en Autores.'],
            ['nombre' => 'archivo', 'etiqueta' => 'Archivo del libro (PDF)', 'tipo' => 'file', 'solo' => 'digital', 'requerido' => $registro?->rutaArchivoDigital === null, 'ayuda' => 'El libro que leerá el cliente; máximo 700 MB.'.($registro?->rutaArchivoDigital ? ' Deje vacío para conservar el actual.' : '')],
        ];
    }

    /** Lo físico pide existencias; lo digital, el archivo del libro; el híbrido, ambos. */
    public function reglas(?Model $registro, array $entrada = []): array
    {
        $formato = FormatoLibro::find($entrada['formatoLibroId'] ?? null);

        return [
            'isbn' => ['required', 'regex:/^([0-9]{9}[0-9X]|[0-9]{13})$/', $this->unico('isbn', $registro)],
            'titulo' => ['required', 'string', 'max:200'],
            'sinopsis' => ['nullable', 'string', 'max:2000'],
            'categoriaId' => ['required', 'integer', Rule::exists('categorias', 'categoriaId')->whereNull('fechaEliminacion')],
            'formatoLibroId' => ['required', 'integer', Rule::exists('formatosLibro', 'formatoLibroId')],
            'precioVenta' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            ...($registro === null ? ['existenciasFisicas' => [$formato?->permiteFisico ? 'required' : 'nullable', 'integer', 'min:0', 'max:100000']] : []),
            'portada' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'autores' => ['required', 'array', 'min:1', 'max:10'],
            'autores.*' => ['integer', 'distinct', Rule::exists('autores', 'autorId')->whereNull('fechaEliminacion')],
            'archivo' => [$formato?->permiteDigital && $registro?->rutaArchivoDigital === null ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:716800'], // 700 MB
        ];
    }

    public function guardar(?Model $registro, array $datos): Model
    {
        return DB::transaction(function () use ($registro, $datos) {
            $libro = $registro ?? new Libro;
            $formato = FormatoLibro::findOrFail($datos['formatoLibroId']);
            $libro->fill($datos);
            if (! $libro->exists) {
                $libro->existenciasFisicas = $formato->permiteFisico ? (int) ($datos['existenciasFisicas'] ?? 0) : 0;
            }
            if (($datos['archivo'] ?? null) instanceof UploadedFile && $formato->permiteDigital) {
                $libro->rutaArchivoDigital = $datos['archivo']->store('libros', 'local');
            }
            if (($datos['portada'] ?? null) instanceof UploadedFile) {
                $libro->rutaPortada = $datos['portada']->store('portadas', 'local');
            }
            $libro->save();

            $libro->autores()->sync(collect($datos['autores'])->values()
                ->mapWithKeys(fn ($id, $i) => [(int) $id => ['ordenAutoria' => $i + 1]])->all());

            return $libro;
        });
    }

    public function recurso(Model $registro): array
    {
        return [
            'libroId' => $registro->libroId,
            'isbn' => $registro->isbn,
            'titulo' => $registro->titulo,
            'sinopsis' => $registro->sinopsis,
            'categoria' => ['categoriaId' => $registro->categoria->categoriaId, 'nombre' => $registro->categoria->nombre],
            'formato' => ['codigo' => $registro->formato->codigo, 'nombre' => $registro->formato->nombre],
            'precioVenta' => $registro->precioVenta,
            'existenciasFisicas' => $registro->existenciasFisicas,
            'disponibilidad' => $registro->disponibilidad,
            'autores' => $registro->autores->map(fn ($a) => ['autorId' => $a->autorId, 'nombreCompleto' => $a->nombreCompleto])->all(),
            'tieneArchivoDigital' => $registro->rutaArchivoDigital !== null,
        ];
    }

    public function motivoNoEliminar(Model $registro): ?string
    {
        $tieneHistorial = DetalleOrdenVenta::where('libroId', $registro->libroId)->exists()
            || LicenciaLectura::where('libroId', $registro->libroId)->exists()
            || $registro->reposiciones()->exists()
            || $registro->seguimientos()->exists();

        return $tieneHistorial ? 'No se puede eliminar: el libro tiene ventas, entradas, licencias o solicitudes.' : null;
    }
}
