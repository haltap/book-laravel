<?php

namespace App\Catalogos;

use App\Models\Autor;
use App\Models\Libro;
use App\Support\Busqueda;
use App\Support\Listas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CatalogoAutores extends Catalogo
{
    public function clave(): string
    {
        return 'autores';
    }

    public function titulo(): string
    {
        return 'Autores';
    }

    public function singular(): string
    {
        return 'autor';
    }

    public function nombre(Model $registro): string
    {
        return $registro->nombreCompleto;
    }

    public function consulta(): Builder
    {
        // Portada de su primera obra con imagen: sirve de retrato de respaldo (los personajes salen en ella).
        $portada = Libro::select('libros.libroId')
            ->join('librosAutores', 'librosAutores.libroId', '=', 'libros.libroId')
            ->whereColumn('librosAutores.autorId', 'autores.autorId')
            ->whereNotNull('libros.rutaPortada')->whereNull('libros.fechaEliminacion')
            ->orderBy('libros.libroId')->limit(1);

        return Autor::select('autores.*')->selectSub($portada, 'portadaLibroId')->withCount('libros');
    }

    public function buscar(Builder $consulta, string $texto): void
    {
        Busqueda::aplicar($consulta, $texto, ['nombreCompleto'], []);
    }

    public function imagenRespaldo(Model $registro, bool $mini = false): ?string
    {
        $libroId = $registro->portadaLibroId
            ?? $registro->libros()->whereNotNull('rutaPortada')->orderBy('libros.libroId')->value('libros.libroId');

        return $libroId ? route('portadas.show', array_filter(['libro' => $libroId, 'm' => $mini ? 1 : null])) : null;
    }

    public function ayudaBusqueda(): string
    {
        return 'Nombre del autor';
    }

    public function orden(): string
    {
        return 'nombreCompleto';
    }

    public function filtros(): array
    {
        $paises = Autor::whereNotNull('nacionalidad')->distinct()->orderBy('nacionalidad')->pluck('nacionalidad');

        return [
            'estado' => [
                'etiqueta' => 'Estado',
                'opciones' => ['1' => 'Activo', '0' => 'Inactivo'],
                'aplicar' => fn (Builder $q, string $v) => $q->where('activo', $v === '1'),
            ],
            'nacionalidad' => [
                'etiqueta' => 'Nacionalidad',
                'opciones' => $paises->combine($paises)->all(),
                'aplicar' => fn (Builder $q, string $pais) => $q->where('nacionalidad', $pais),
            ],
        ];
    }

    public function valor(Model $registro, string $campo): mixed
    {
        return $campo === 'fechaNacimiento' ? $registro->fechaNacimiento?->format('Y-m-d') : parent::valor($registro, $campo);
    }

    public function columnas(Model $registro): array
    {
        return ['Nombre' => $registro->nombreCompleto, 'Nacionalidad' => $registro->nacionalidad, 'Nacimiento' => $registro->fechaNacimiento?->format('d/m/Y') ?? $registro->anioNacimiento, 'Libros' => $registro->libros_count, 'Estado' => $registro->activo ? 'Activo' : 'Inactivo'];
    }

    public function detalle(Model $registro): array
    {
        return $this->columnas($registro) + ['Biografía' => $registro->biografia];
    }

    public function campos(?Model $registro): array
    {
        return [
            ['nombre' => 'nombreCompleto', 'etiqueta' => 'Nombre completo', 'tipo' => 'text', 'requerido' => true, 'max' => 150],
            ['nombre' => 'nacionalidad', 'etiqueta' => 'País o nacionalidad', 'tipo' => 'select', 'opciones' => Listas::opciones(Listas::PAISES, Autor::whereNotNull('nacionalidad')->distinct()->pluck('nacionalidad')->push($registro?->nacionalidad)), 'ayuda' => 'Opcional. Escriba en la barra para buscar en la lista.'],
            ['nombre' => 'fechaNacimiento', 'etiqueta' => 'Fecha de nacimiento', 'tipo' => 'date', 'desde' => '1000-01-01', 'hasta' => date('Y-m-d'),
                'ayuda' => $registro?->anioNacimiento && ! $registro->fechaNacimiento ? 'Registrado solo el año: '.$registro->anioNacimiento.'. Elija la fecha completa si la conoce.' : 'Opcional.'],
            ['nombre' => 'biografia', 'etiqueta' => 'Biografía o reseña editorial', 'tipo' => 'textarea', 'filas' => 5, 'max' => 2000, 'ayuda' => 'Opcional. Máximo 2000 caracteres.'],
            ['nombre' => 'foto', 'etiqueta' => 'Retrato (JPG, PNG o WebP)', 'tipo' => 'file', 'vista' => true, 'quitar' => 'quitarFoto', 'acepta' => 'image/jpeg,image/png,image/webp', 'ayuda' => 'Opcional, hasta 5 MB.'],
            ['nombre' => 'activo', 'etiqueta' => 'Autor activo (aparece al registrar libros)', 'tipo' => 'checkbox', 'porDefecto' => true],
        ];
    }

    public function reglas(?Model $registro): array
    {
        return [
            'nombreCompleto' => ['required', 'string', 'max:150', $this->unico('nombreCompleto', $registro)],
            'nacionalidad' => ['nullable', 'string', 'max:80'],
            'anioNacimiento' => ['nullable', 'integer', 'between:1000,'.date('Y')],
            'fechaNacimiento' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01', 'before_or_equal:today'],
            'biografia' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'quitarFoto' => ['nullable', 'boolean'],
            'activo' => ['nullable', 'boolean'],
        ];
    }

    public function guardar(?Model $registro, array $datos): Model
    {
        return DB::transaction(function () use ($registro, $datos) {
            $autor = $registro ?? new Autor;
            $teniaFecha = $autor->fechaNacimiento !== null;
            $autor->fill($datos);
            // El año acompaña a la fecha. Sin fecha, se conserva el año que ya se conocía.
            if ($autor->fechaNacimiento) {
                $autor->anioNacimiento = $autor->fechaNacimiento->year;
            } elseif ($teniaFecha) {
                $autor->anioNacimiento = null;
            }
            $quitar = filter_var($datos['quitarFoto'] ?? false, FILTER_VALIDATE_BOOLEAN);
            if (($datos['foto'] ?? null) instanceof UploadedFile) {
                $autor->rutaFoto && Storage::disk('local')->delete($autor->rutaFoto);
                $autor->rutaFoto = $datos['foto']->store('autores', 'local');
            } elseif ($quitar && $autor->rutaFoto) {
                Storage::disk('local')->delete($autor->rutaFoto);
                $autor->rutaFoto = null;
            }
            $autor->save();

            return $autor;
        });
    }

    public function imagen(Model $registro): ?string
    {
        return $registro->rutaFoto ? route('autores.foto', ['autor' => $registro->autorId, 'v' => $registro->fechaActualizacion?->timestamp]) : null;
    }

    /** El círculo de la ficha muestra el retrato; sin él, las iniciales. */
    public function avatar(Model $registro): ?string
    {
        return $this->imagen($registro);
    }

    public function recurso(Model $registro): array
    {
        return [
            'autorId' => $registro->autorId,
            'nombreCompleto' => $registro->nombreCompleto,
            'nacionalidad' => $registro->nacionalidad,
            'anioNacimiento' => $registro->anioNacimiento,
            'biografia' => $registro->biografia,
            'activo' => $registro->activo,
            'libros' => $registro->libros_count,
        ];
    }

    /** Se retira aunque tenga libros: ellos conservan el nombre. */
    public function motivoNoEliminar(Model $registro): ?string
    {
        return null;
    }

    public function estadisticas(): array
    {
        return [
            ['Autores', Autor::count(), 'pencil-square', Autor::has('libros')->count().' con libros'],
            ['Activos', Autor::where('activo', true)->count(), 'check-circle', 'Disponibles al registrar libros'],
            ['Nacionalidades', Autor::whereNotNull('nacionalidad')->distinct()->count('nacionalidad'), 'globe-americas', 'Entre los autores registrados'],
            ['Retirados', Autor::onlyTrashed()->count(), 'archive-box', 'Sus libros conservan el nombre'],
        ];
    }

    public function avisoRetiro(): string
    {
        return 'Sus libros lo siguen mostrando, pero no se podrá elegir para otros.';
    }

    public function consejos(): array
    {
        return [
            'Escriba el nombre tal como aparece en la portada.',
            'Un retrato y una biografía corta completan su ficha.',
            'Desmarque «activo» para ocultarlo al registrar libros sin retirarlo.',
        ];
    }
}
