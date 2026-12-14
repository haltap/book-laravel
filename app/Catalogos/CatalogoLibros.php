<?php

namespace App\Catalogos;

use App\Models\LicenciaLectura;
use App\Models\Autor;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\EstadoReposicion;
use App\Models\Catalogos\FormatoLibro;
use App\Models\Categoria;
use App\Models\DetalleOrdenVenta;
use App\Models\Etiqueta;
use App\Models\Libro;
use App\Services\MiniaturaPortada;
use App\Support\Busqueda;
use App\Support\Isbn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Las existencias solo se capturan al crear: después cambian con las órdenes y la
 * reposición de inventario (que además avisa a la lista de deseados).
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
        return Libro::with(['categoria', 'formato', 'autores', 'etiquetas']);
    }

    public function buscar(Builder $consulta, string $texto): void
    {
        Busqueda::aplicar($consulta, $texto, ['titulo', 'isbn', 'editorial', 'saga'], ['autores' => ['nombreCompleto'], 'categoria' => ['nombre'], 'etiquetas' => ['nombre']]);
    }

    public function ayudaBusqueda(): string
    {
        return 'Título, ISBN, autor o editorial';
    }

    public function orden(): string
    {
        return 'titulo';
    }

    public function ordenes(): array
    {
        return parent::ordenes() + [
            'menor' => ['Menor precio', 'precioVenta', 'asc'],
            'mayor' => ['Mayor precio', 'precioVenta', 'desc'],
        ];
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
                'opciones' => ['FISICO' => 'Físico', 'DIGITAL' => 'Digital'],
                'aplicar' => fn (Builder $q, string $codigo) => $q->whereHas('formato',
                    fn (Builder $f) => $f->where($codigo === 'FISICO' ? 'permiteFisico' : 'permiteDigital', true)),
            ],
            'anio' => [
                'etiqueta' => 'Año',
                'opciones' => Libro::whereNotNull('anioPublicacion')->distinct()->orderByDesc('anioPublicacion')->pluck('anioPublicacion', 'anioPublicacion')->all(),
                'aplicar' => fn (Builder $q, string $anio) => $q->where('anioPublicacion', (int) $anio),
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
        // La ficha de un libro solo digital no habla de existencias: no tiene unidades.
        $base = collect($this->columnas($registro))->except($registro->formato->permiteFisico ? [] : ['Existencias'])->all();

        return $base + [
            'Autores' => $registro->autores->pluck('nombreCompleto')->join(', '),
            'Editorial' => $registro->editorial ?: '—',
            'Año de publicación' => $registro->anioPublicacion ?: '—',
            'Páginas' => $registro->paginas ?: '—',
            'Clasificación' => $registro->clasificacionEdad !== null ? Libro::CLASIFICACIONES[$registro->clasificacionEdad] : '—',
            'Etiquetas' => $registro->etiquetas->pluck('nombre')->join(', ') ?: '—',
            'Saga' => $registro->saga ? $registro->saga.' · tomo '.$registro->numeroTomo : '—',
            'Sinopsis' => $registro->sinopsis ?: 'Sin sinopsis',
            'Archivo digital' => $registro->rutaArchivoDigital ? basename($registro->rutaArchivoDigital) : 'Sin archivo',
        ];
    }

    public function valor(Model $registro, string $campo): mixed
    {
        return match ($campo) {
            'autores' => $registro->autores->pluck('autorId')->all(),
            'etiquetas' => $registro->etiquetas->pluck('etiquetaId')->all(),
            default => parent::valor($registro, $campo),
        };
    }

    public function preparar(array $entrada): array
    {
        $saga = Busqueda::normalizar($entrada['sagaNueva'] ?? '') ?: Busqueda::normalizar($entrada['saga'] ?? '');
        $entrada['saga'] = $saga === '' ? null : $saga;
        unset($entrada['sagaNueva']);
        $editorial = Busqueda::normalizar($entrada['editorialNueva'] ?? '') ?: Busqueda::normalizar($entrada['editorial'] ?? '');
        $entrada['editorial'] = $editorial === '' ? null : mb_substr($editorial, 0, 120);
        unset($entrada['editorialNueva']);
        if ($entrada['saga'] === null) {
            $entrada['numeroTomo'] = null; // obra independiente: no hay tomo
        }
        if (is_string($entrada['isbn'] ?? null)) {
            $entrada['isbn'] = strtoupper(str_replace(['-', ' '], '', $entrada['isbn']));
        }

        return $entrada;
    }

    /** Formatos que se pueden elegir: ya no se ofrece Híbrido, salvo para conservar un libro que lo es. */
    private function formatosElegibles(?Model $registro): Collection
    {
        return FormatoLibro::activos()->get()
            ->reject(fn (FormatoLibro $f) => $f->codigo === FormatoLibro::HIBRIDO && $registro?->formatoLibroId !== $f->formatoLibroId)
            ->values();
    }

    public function campos(?Model $registro): array
    {
        $formatos = $this->formatosElegibles($registro);
        $campos = [
            $registro === null
                ? ['nombre' => 'isbn', 'etiqueta' => 'ISBN', 'tipo' => 'text', 'generar' => route('libros.isbn-nuevo'), 'ayuda' => '10 o 13 caracteres; se aceptan guiones. Si no tiene uno (p. ej. una edición digital propia), deje el campo vacío o pulse «Generar»: se asigna un ISBN interno válido.']
                : ['nombre' => 'isbn', 'etiqueta' => 'ISBN', 'tipo' => 'text', 'requerido' => true, 'ayuda' => '10 o 13 caracteres; se aceptan guiones.'],
            ['nombre' => 'titulo', 'etiqueta' => 'Título', 'tipo' => 'text', 'requerido' => true],
            ['nombre' => 'sinopsis', 'etiqueta' => 'Sinopsis', 'tipo' => 'textarea', 'ayuda' => 'Opcional. Se muestra en la ficha y en la biblioteca digital.'],
            ['nombre' => 'categoriaId', 'etiqueta' => 'Categoría', 'tipo' => 'select', 'requerido' => true, 'opciones' => Categoria::withTrashed()->where(fn ($q) => $q->whereNull('fechaEliminacion')->orWhere('categoriaId', $registro?->categoriaId))->orderBy('nombre')->pluck('nombre', 'categoriaId')->all()],
            ['nombre' => 'categoriaNueva', 'etiqueta' => '¿No está la categoría? Escriba una nueva', 'tipo' => 'text', 'max' => 60, 'ayuda' => 'Opcional. Se crea al guardar el libro y reemplaza a la categoría elegida arriba.'],
            ['nombre' => 'clasificacionEdad', 'etiqueta' => 'Clasificación por edad', 'tipo' => 'select', 'opciones' => Libro::CLASIFICACIONES, 'ayuda' => 'Opcional. Se muestra como insignia en la ficha.'],
            ['nombre' => 'etiquetas', 'etiqueta' => 'Etiquetas', 'tipo' => 'chips', 'opciones' => Etiqueta::orderBy('nombre')->pluck('nombre', 'etiquetaId')->all(), 'ayuda' => 'Opcional. Marque las que describen el libro; se pueden quitar en cualquier momento.'],
            ['nombre' => 'etiquetasNuevas', 'etiqueta' => '¿Falta una etiqueta? Escriba las nuevas', 'tipo' => 'text', 'max' => 200, 'ayuda' => 'Opcional. Separe con comas; se crean al guardar y se suman a las marcadas.'],
            ['nombre' => 'saga', 'etiqueta' => 'Saga o serie', 'tipo' => 'select', 'vacio' => 'No aplica (sin saga)', 'buscable' => true,
                'opciones' => Libro::whereNotNull('saga')->distinct()->orderBy('saga')->pluck('saga', 'saga')->all(),
                'ayuda' => 'Elija «No aplica» si es una obra independiente. Escriba en la barra para buscar.'],
            ['nombre' => 'sagaNueva', 'etiqueta' => '¿Es una saga nueva? Escriba su nombre', 'tipo' => 'text', 'max' => 120, 'ayuda' => 'Opcional. Reemplaza a la saga elegida arriba; use el mismo nombre en todos los tomos.'],
            ['nombre' => 'numeroTomo', 'etiqueta' => 'Número de tomo', 'tipo' => 'number', 'min' => 1, 'requerido' => true, 'dependeDe' => ['saga', 'sagaNueva'], 'ayuda' => 'Posición dentro de la saga (1 a 99). No se repite en la misma saga y formato: la edición impresa y la digital pueden usar el mismo número.'],
            ['nombre' => 'formatoLibroId', 'etiqueta' => 'Formato', 'tipo' => 'select', 'requerido' => true, 'opciones' => $formatos->pluck('nombre', 'formatoLibroId')->all(),
                'ayuda' => 'Para ofrecer la edición impresa y la digital, registre cada una y vincúlelas más abajo.',
                'formatos' => $formatos->mapWithKeys(fn (FormatoLibro $f) => [$f->formatoLibroId => ['fisico' => $f->permiteFisico, 'digital' => $f->permiteDigital]])->all()],
            ['nombre' => 'edicionVinculadaId', 'etiqueta' => 'Vincular con la otra edición', 'tipo' => 'select', 'vacio' => 'Sin vincular', 'buscable' => true,
                // El formulario solo ofrece las de formato contrario al elegido (el servidor vuelve a validarlo).
                'opciones' => $this->candidatosVinculo($registro), 'vinculo' => $this->tiposVinculo(),
                'ayuda' => 'Opcional. Si este libro es la edición impresa (o la digital) de otro ya registrado, vincúlelos: en la tienda el cliente podrá cambiar entre ambas. Solo aplica a formato Físico o Digital, no Híbrido.'],
            ['nombre' => 'precioVenta', 'etiqueta' => 'Precio de venta (L)', 'tipo' => 'number', 'requerido' => true, 'paso' => '0.01'],
            ['nombre' => 'editorial', 'etiqueta' => 'Editorial', 'tipo' => 'select', 'vacio' => 'Seleccione o escriba una nueva abajo', 'buscable' => true, 'nota' => 'obligatorio en edición impresa',
                'opciones' => Libro::whereNotNull('editorial')->where('editorial', '!=', '')->distinct()->orderBy('editorial')->pluck('editorial', 'editorial')->all(),
                'ayuda' => 'Escriba en la barra para buscar entre las editoriales ya registradas.'],
            ['nombre' => 'editorialNueva', 'etiqueta' => '¿No está la editorial? Escriba una nueva', 'tipo' => 'text', 'max' => 120, 'ayuda' => 'Opcional. Reemplaza a la editorial elegida arriba y queda disponible para los próximos libros.'],
            ['nombre' => 'anioPublicacion', 'etiqueta' => 'Año de publicación', 'tipo' => 'number', 'min' => 1400, 'nota' => 'obligatorio en edición impresa'],
            ['nombre' => 'paginas', 'etiqueta' => 'Número de páginas', 'tipo' => 'number', 'min' => 1, 'nota' => 'obligatorio en edición impresa'],
        ];
        if ($registro === null) {
            $campos[] = ['nombre' => 'existenciasFisicas', 'etiqueta' => 'Existencias iniciales', 'tipo' => 'number', 'solo' => 'fisico', 'requerido' => true, 'ayuda' => 'Ejemplares impresos que ingresan. Después se actualizan con órdenes y reposiciones.'];
        }

        return [
            ...$campos,
            ['nombre' => 'portada', 'etiqueta' => 'Portada (JPG, PNG o WebP)', 'tipo' => 'file', 'vista' => true, 'quitar' => 'quitarPortada', 'acepta' => 'image/jpeg,image/png,image/webp', 'ayuda' => 'Opcional, hasta 5 MB. Se guarda además una miniatura ligera para el catálogo.'],
            ['nombre' => 'autores', 'etiqueta' => 'Autores', 'tipo' => 'chips', 'caja' => true, 'requerido' => true, 'opciones' => Autor::withTrashed()->where(fn ($q) => $q->where(fn ($a) => $a->where('activo', true)->whereNull('fechaEliminacion'))->orWhereIn('autorId', $registro?->autores->pluck('autorId') ?? []))->orderBy('nombreCompleto')->pluck('nombreCompleto', 'autorId')->all(), 'ayuda' => 'Toque para marcar o quitar (hasta 10). Use la barra para buscar; si falta alguien, escríbalo abajo.'],
            ['nombre' => 'autoresNuevos', 'etiqueta' => '¿Falta un autor? Escriba los nuevos', 'tipo' => 'text', 'max' => 500, 'ayuda' => 'Opcional. Separe con comas; se crean al guardar y se suman a los elegidos arriba.'],
            ['nombre' => 'archivo', 'etiqueta' => 'Archivo del libro (PDF)', 'tipo' => 'file', 'solo' => 'digital', 'requerido' => $registro?->rutaArchivoDigital === null, 'ayuda' => 'El libro que leerá el cliente; máximo 700 MB.'.($registro?->rutaArchivoDigital ? ' Deje vacío para conservar el actual.' : '')],
        ];
    }

    /**
     * Libros que pueden ser la otra edición: de formato distinto (impreso ↔ digital), no híbridos y
     * sin otro vínculo (salvo el que ya tiene este libro).
     *
     * @return array<int, string> id => texto
     */
    private function candidatosVinculo(?Model $registro): array
    {
        return Libro::with('formato')
            ->whereHas('formato', fn (Builder $f) => $f->whereColumn('permiteFisico', '!=', 'permiteDigital'))
            ->when($registro, fn (Builder $q) => $q->where('libroId', '!=', $registro->libroId))
            ->where(fn (Builder $q) => $q->whereNull('edicionVinculadaId')
                ->when($registro, fn (Builder $w) => $w->orWhere('edicionVinculadaId', $registro->libroId)))
            ->orderBy('titulo')->get()
            ->mapWithKeys(fn (Libro $l) => [$l->libroId => "{$l->titulo} · ".($l->formato->permiteFisico ? 'Físico' : 'Digital')." · ISBN {$l->isbn}"])
            ->all();
    }

    /** @return array<int, string> libroId => fisico|digital, para filtrar el vínculo según el formato. */
    private function tiposVinculo(): array
    {
        return Libro::with('formato')->get()
            ->mapWithKeys(fn (Libro $l) => [$l->libroId => $l->formato->permiteFisico ? 'fisico' : 'digital'])
            ->all();
    }

    /** @return array<int, int> formatos que comparten soporte con este (un híbrido comparte con los dos). */
    private function formatosQueChocan(FormatoLibro $formato): array
    {
        return FormatoLibro::all()
            ->filter(fn (FormatoLibro $f) => ($f->permiteFisico && $formato->permiteFisico) || ($f->permiteDigital && $formato->permiteDigital))
            ->pluck('formatoLibroId')->all();
    }

    /** Lo físico pide existencias; lo digital, el archivo del libro; el híbrido, ambos. */
    public function reglas(?Model $registro, array $entrada = []): array
    {
        $formato = FormatoLibro::find($entrada['formatoLibroId'] ?? null);

        return [
            // Al crear puede quedar vacío: se asigna un ISBN interno (ver guardar()).
            'isbn' => [$registro === null ? 'nullable' : 'required', 'regex:/^([0-9]{9}[0-9X]|[0-9]{13})$/', $this->unico('isbn', $registro)],
            'titulo' => ['required', 'string', 'max:200'],
            'sinopsis' => ['nullable', 'string', 'max:2000'],
            'categoriaId' => ['required_without:categoriaNueva', 'nullable', 'integer', Rule::exists('categorias', 'categoriaId')->where(fn ($q) => $q->whereNull('fechaEliminacion')->orWhere('categoriaId', $registro?->categoriaId))],
            'categoriaNueva' => ['nullable', 'string', 'max:60'],
            'clasificacionEdad' => ['nullable', 'integer', Rule::in(array_keys(Libro::CLASIFICACIONES))],
            'etiquetas' => ['nullable', 'array', 'max:30'],
            'etiquetas.*' => ['nullable', 'integer', 'distinct', Rule::exists('etiquetas', 'etiquetaId')->whereNull('fechaEliminacion')],
            'etiquetasNuevas' => ['nullable', 'string', 'max:200'],
            'saga' => ['nullable', 'string', 'max:120', 'required_with:numeroTomo'],
            'numeroTomo' => ['nullable', 'integer', 'between:1,99', 'required_with:saga',
                // La edición impresa y la digital llevan su propia numeración: el tomo 1 puede existir en ambas.
                Rule::unique('libros', 'numeroTomo')->where(fn ($q) => $q->where('saga', $entrada['saga'] ?? null)
                    ->when($formato, fn ($w) => $w->whereIn('formatoLibroId', $this->formatosQueChocan($formato))))
                    ->ignore($registro?->getKey(), 'libroId')->whereNull('fechaEliminacion')],
            'formatoLibroId' => ['required', 'integer', Rule::in($this->formatosElegibles($registro)->pluck('formatoLibroId')->all())],
            'precioVenta' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'edicionVinculadaId' => ['nullable', 'integer', function (string $atributo, mixed $valor, \Closure $falla) use ($registro, $formato) {
                $otro = Libro::with('formato')->find($valor);
                if ($otro === null) {
                    return $falla('El libro elegido no existe.');
                }
                if ($registro && $otro->is($registro)) {
                    return $falla('Un libro no puede vincularse consigo mismo.');
                }
                if (! $formato || $formato->permiteFisico === $formato->permiteDigital || ! $otro->admiteVinculo()) {
                    return $falla('Solo se vinculan libros de formato Físico con libros de formato Digital (no Híbrido).');
                }
                if ($formato->permiteFisico === $otro->formato->permiteFisico) {
                    return $falla('La otra edición debe tener el formato contrario: '.($formato->permiteFisico ? 'Digital' : 'Físico').'.');
                }
                if ($otro->edicionVinculadaId !== null && $otro->edicionVinculadaId !== $registro?->libroId) {
                    return $falla('Ese libro ya está vinculado con otra edición.');
                }
            }],
            // Datos de la edición impresa: se exigen cuando el formato incluye lo físico.
            'editorial' => [$formato?->permiteFisico ? 'required' : 'nullable', 'string', 'max:120'],
            'anioPublicacion' => [$formato?->permiteFisico ? 'required' : 'nullable', 'integer', 'between:1400,'.((int) date('Y') + 1)],
            'paginas' => [$formato?->permiteFisico ? 'required' : 'nullable', 'integer', 'between:1,20000'],
            ...($registro === null ? ['existenciasFisicas' => [$formato?->permiteFisico ? 'required' : 'nullable', 'integer', 'min:0', 'max:100000']] : []),
            'portada' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'quitarPortada' => ['nullable', 'boolean'],
            'autores' => ['required_without:autoresNuevos', 'nullable', 'array', 'max:11'], // 10 + el valor vacío de las pastillas
            'autoresNuevos' => ['nullable', 'string', 'max:500'],
            'autores.*' => ['nullable', 'integer', 'distinct', Rule::exists('autores', 'autorId')->where(fn ($q) => $q->whereNull('fechaEliminacion')->orWhereIn('autorId', $registro?->autores->modelKeys() ?? []))],
            'archivo' => [$formato?->permiteDigital && $registro?->rutaArchivoDigital === null ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:716800'], // 700 MB
        ];
    }

    public function guardar(?Model $registro, array $datos): Model
    {
        return DB::transaction(function () use ($registro, $datos) {
            $libro = $registro ?? new Libro;
            $formato = FormatoLibro::findOrFail($datos['formatoLibroId']);
            if (filled($datos['categoriaNueva'] ?? null)) {
                $datos['categoriaId'] = $this->categoriaNueva(trim($datos['categoriaNueva']))->categoriaId;
            }
            if ($registro === null && blank($datos['isbn'] ?? null)) {
                $datos['isbn'] = Isbn::siguienteInterno();
            }
            $libro->fill($datos);
            $nuevoVinculo = $formato->permiteFisico !== $formato->permiteDigital && filled($datos['edicionVinculadaId'] ?? null)
                ? (int) $datos['edicionVinculadaId'] : null;
            $anterior = $libro->getOriginal('edicionVinculadaId');
            $libro->edicionVinculadaId = null; // se fija después, cuando el otro lado ya quedó libre
            if (! $libro->exists) {
                $libro->existenciasFisicas = (int) ($datos['existenciasFisicas'] ?? 0);
            }
            if (! $formato->permiteFisico) {
                $libro->existenciasFisicas = 0; // lo digital no tiene unidades: nunca se agota ni se repone
            }
            if (($datos['archivo'] ?? null) instanceof UploadedFile && $formato->permiteDigital) {
                $libro->rutaArchivoDigital = $datos['archivo']->store('libros', 'local');
            }
            if (($datos['portada'] ?? null) instanceof UploadedFile) {
                $this->borrarPortada($libro);
                $libro->rutaPortada = $datos['portada']->store('portadas', 'local');
                app(MiniaturaPortada::class)->generar($libro->rutaPortada);
            } elseif (filter_var($datos['quitarPortada'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                $this->borrarPortada($libro);
                $libro->rutaPortada = null;
            }
            $libro->save();
            $this->vincular($libro, $anterior ? (int) $anterior : null, $nuevoVinculo);

            $ids = collect($datos['autores'] ?? [])->filter()->map(fn ($id) => (int) $id)
                ->merge($this->autoresNuevos((string) ($datos['autoresNuevos'] ?? '')))->unique()->values();
            if ($ids->isEmpty() || $ids->count() > 10) {
                throw ValidationException::withMessages(['autores' => 'Indique entre 1 y 10 autores.']);
            }
            $libro->autores()->sync($ids->mapWithKeys(fn ($id, $i) => [$id => ['ordenAutoria' => $i + 1]])->all());

            if (array_key_exists('etiquetas', $datos) || filled($datos['etiquetasNuevas'] ?? null)) {
                $marcadas = collect($datos['etiquetas'] ?? [])->filter()->map(fn ($id) => (int) $id)
                    ->merge($this->etiquetasNuevas((string) ($datos['etiquetasNuevas'] ?? '')))->unique()->values();
                $libro->etiquetas()->sync($marcadas->all());
            }

            return $libro;
        });
    }

    /** Mantiene el vínculo simétrico: suelta al compañero anterior y enlaza con el nuevo. */
    private function vincular(Libro $libro, ?int $anterior, ?int $nuevo): void
    {
        if ($anterior !== null && $anterior !== $nuevo) {
            Libro::find($anterior)?->forceFill(['edicionVinculadaId' => null])->save();
        }
        if ($nuevo !== null) {
            $otro = Libro::findOrFail($nuevo);
            $otro->forceFill(['edicionVinculadaId' => $libro->libroId])->save();
            $libro->forceFill(['edicionVinculadaId' => $nuevo])->save();
        }
    }

    /** Crea (o reutiliza, incluso si estaba eliminada) las etiquetas escritas a mano y devuelve sus ids. */
    private function etiquetasNuevas(string $texto): Collection
    {
        return collect(explode(',', $texto))->map(fn ($n) => mb_substr(Busqueda::normalizar($n), 0, 40))->filter()
            ->unique(fn ($n) => mb_strtolower($n))
            ->map(function (string $nombre) {
                $existente = Etiqueta::withTrashed()->whereRaw('lower(nombre) = ?', [mb_strtolower($nombre)])->first();
                if ($existente?->trashed()) {
                    $existente->restore();
                }

                return ($existente ?? Etiqueta::create(['nombre' => $nombre]))->etiquetaId;
            })->values();
    }

    private function categoriaNueva(string $nombre): Categoria
    {
        $existente = Categoria::withTrashed()->whereRaw('lower(nombre) = ?', [mb_strtolower($nombre)])->first();
        if ($existente) {
            if ($existente->trashed()) {
                $existente->restore();
            }

            return $existente;
        }

        $base = Str::upper(Str::substr(Str::ascii(preg_replace('/[^\pL\pN]/u', '', $nombre)), 0, 3)) ?: 'CAT';
        $codigo = $base;
        for ($i = 2; Categoria::withTrashed()->where('codigo', $codigo)->exists(); $i++) {
            $codigo = $base.$i;
        }

        return Categoria::create([
            'codigo' => $codigo, 'nombre' => $nombre,
            'estadoRegistroId' => EstadoRegistro::idDe(EstadoRegistro::ACTIVO),
        ]);
    }

    /** @return Collection<int, int> ids de los autores, creando los que no existan */
    private function autoresNuevos(string $texto)
    {
        return collect(preg_split('/[,;\n]+/', $texto))->map(fn ($n) => trim((string) $n))->filter()->unique()
            ->map(function (string $nombre) {
                $autor = Autor::withTrashed()->firstOrCreate(['nombreCompleto' => Str::limit($nombre, 150, '')], ['nacionalidad' => null]);
                if ($autor->trashed()) {
                    $autor->restore();
                }

                return $autor->autorId;
            });
    }

    private function borrarPortada(Libro $libro): void
    {
        if ($libro->rutaPortada) {
            Storage::disk('local')->delete([$libro->rutaPortada, app(MiniaturaPortada::class)->ruta($libro->rutaPortada)]);
        }
    }

    public function imagen(Model $registro): ?string
    {
        return $registro->rutaPortada ? route('portadas.show', ['libro' => $registro->libroId, 'v' => $registro->fechaActualizacion?->timestamp]) : null;
    }

    public function recurso(Model $registro): array
    {
        return [
            'libroId' => $registro->libroId,
            'isbn' => $registro->isbn,
            'titulo' => $registro->titulo,
            'sinopsis' => $registro->sinopsis,
            'editorial' => $registro->editorial,
            'anioPublicacion' => $registro->anioPublicacion,
            'paginas' => $registro->paginas,
            'saga' => $registro->saga,
            'clasificacionEdad' => $registro->clasificacionEdad,
            'etiquetas' => $registro->etiquetas->map(fn ($e) => ['etiquetaId' => $e->etiquetaId, 'nombre' => $e->nombre])->all(),
            'numeroTomo' => $registro->numeroTomo,
            'edicionVinculadaId' => $registro->edicionVinculadaId,
            'categoria' => ['categoriaId' => $registro->categoria->categoriaId, 'nombre' => $registro->categoria->nombre],
            'formato' => ['codigo' => $registro->formato->codigo, 'nombre' => $registro->formato->nombre],
            'precioVenta' => $registro->precioVenta,
            'existenciasFisicas' => $registro->existenciasFisicas,
            'disponibilidad' => $registro->disponibilidad,
            'autores' => $registro->autores->map(fn ($a) => ['autorId' => $a->autorId, 'nombreCompleto' => $a->nombreCompleto])->all(),
            'tieneArchivoDigital' => $registro->rutaArchivoDigital !== null,
        ];
    }

    /**
     * Un libro con historial se puede retirar: el borrado es suave y lo vendido sigue a la vista.
     * Solo lo impiden las operaciones a medias, que todavía necesitan el libro a la venta.
     */
    public function motivoNoEliminar(Model $registro): ?string
    {
        $abiertos = [EstadoOrden::PENDIENTE, EstadoOrden::CONFIRMADA];
        $pendiente = DetalleOrdenVenta::where('libroId', $registro->libroId)
            ->whereHas('orden.estado', fn ($q) => $q->whereIn('codigo', $abiertos))->exists()
            || $registro->reposiciones()
                ->whereHas('estado', fn ($q) => $q->where('codigo', EstadoReposicion::BORRADOR))->exists();

        return $pendiente ? 'No se puede retirar todavía: el libro tiene pedidos pendientes o confirmados sin facturar, o entradas en borrador. Termínelos o anúlelos primero.' : null;
    }

    /** Al retirar el libro también salen sus favoritos y listas de espera: ya no habrá nada que avisar. */
    public function eliminar(Model $registro): void
    {
        DB::transaction(function () use ($registro) {
            parent::eliminar($registro);
            $registro->seguimientos()->get()->each->delete();
        });
    }

    public function estadisticas(): array
    {
        return [
            ['Libros en catálogo', Libro::count(), 'book-open', 'En '.Libro::distinct()->count('categoriaId').' categorías'],
            ['Impresos agotados', Libro::where('existenciasFisicas', 0)->whereHas('formato', fn ($f) => $f->where('permiteFisico', true))->count(), 'exclamation-triangle', 'Conviene reponerlos'],
            ['Con edición digital', Libro::whereHas('formato', fn ($f) => $f->where('permiteDigital', true))->count(), 'device-tablet', 'Se leen en línea'],
            ['Retirados', Libro::onlyTrashed()->count(), 'archive-box', 'No aparecen en la tienda'],
        ];
    }

    public function avisoRetiro(): string
    {
        return 'Dejará de venderse; quien ya lo compró lo conserva en su historial.';
    }

    public function consejos(): array
    {
        return [
            'Una portada clara ayuda a reconocer el libro en la tienda.',
            'La sinopsis aparece en la ficha y en la biblioteca digital.',
            'Vincule la edición impresa con la digital para que el cliente elija.',
        ];
    }
}
