<?php

namespace App\Catalogos;

use App\Models\Cliente;
use App\Models\SecuenciaDocumento;
use App\Services\NumeracionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CatalogoClientes extends Catalogo
{
    public function __construct(private NumeracionService $numeracion) {}

    public function clave(): string
    {
        return 'clientes';
    }

    public function titulo(): string
    {
        return 'Clientes';
    }

    public function singular(): string
    {
        return 'cliente';
    }

    public function nombre(Model $registro): string
    {
        return $registro->nombreCompleto;
    }

    public function consulta(): Builder
    {
        return Cliente::with('estado');
    }

    public function buscar(Builder $consulta, string $texto): void
    {
        $consulta->where(fn (Builder $w) => $w->where('nombreCompleto', 'like', "%{$texto}%")
            ->orWhere('codigo', 'like', "%{$texto}%")->orWhere('correo', 'like', "%{$texto}%")
            ->orWhere('rtnIdentidad', 'like', "%{$texto}%"));
    }

    public function ayudaBusqueda(): string
    {
        return 'Nombre, código, correo o identidad';
    }

    public function orden(): string
    {
        return 'nombreCompleto';
    }

    public function filtros(): array
    {
        return ['estado' => $this->filtroEstado()];
    }

    public function columnas(Model $registro): array
    {
        return [
            'Código' => $registro->codigo,
            'Nombre' => $registro->nombreCompleto,
            'Correo' => $registro->correo,
            'Teléfono' => $registro->telefono,
            'Estado' => $registro->estado->nombre,
        ];
    }

    public function detalle(Model $registro): array
    {
        return $this->columnas($registro) + ['RTN o identidad' => $registro->rtnIdentidad, 'Dirección de envío' => $registro->direccionEnvio];
    }

    public function campos(?Model $registro): array
    {
        return [
            ['nombre' => 'nombreCompleto', 'etiqueta' => 'Nombre completo', 'tipo' => 'text', 'requerido' => true],
            ['nombre' => 'correo', 'etiqueta' => 'Correo electrónico', 'tipo' => 'email', 'requerido' => true],
            ['nombre' => 'rtnIdentidad', 'etiqueta' => 'RTN o identidad', 'tipo' => 'text', 'ayuda' => '13 o 14 dígitos.'],
            ['nombre' => 'telefono', 'etiqueta' => 'Teléfono', 'tipo' => 'text'],
            $this->campoEstado(),
            ['nombre' => 'direccionEnvio', 'etiqueta' => 'Dirección de envío', 'tipo' => 'textarea'],
        ];
    }

    public function reglas(?Model $registro): array
    {
        return [
            'nombreCompleto' => ['required', 'string', 'max:150'],
            'correo' => ['required', 'email', 'max:150', $this->unico('correo', $registro)],
            'rtnIdentidad' => ['nullable', 'regex:/^[0-9]{13,14}$/', $this->unico('rtnIdentidad', $registro)],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccionEnvio' => ['nullable', 'string', 'max:255'],
            'estadoRegistroId' => $this->reglaEstado(),
        ];
    }

    /** El código CLI- lo asigna el sistema al crear. */
    public function guardar(?Model $registro, array $datos): Model
    {
        return DB::transaction(function () use ($registro, $datos) {
            $cliente = $registro ?? new Cliente;
            $cliente->fill($datos);
            if (! $cliente->exists) {
                $cliente->codigo = $this->numeracion->siguiente(SecuenciaDocumento::CLIENTES);
            }
            $cliente->save();

            return $cliente;
        });
    }

    public function recurso(Model $registro): array
    {
        return [
            'clienteId' => $registro->clienteId,
            'codigo' => $registro->codigo,
            'nombreCompleto' => $registro->nombreCompleto,
            'correo' => $registro->correo,
            'rtnIdentidad' => $registro->rtnIdentidad,
            'telefono' => $registro->telefono,
            'direccionEnvio' => $registro->direccionEnvio,
            'estado' => ['codigo' => $registro->estado->codigo, 'nombre' => $registro->estado->nombre],
        ];
    }

    public function motivoNoEliminar(Model $registro): ?string
    {
        $tieneHistorial = $registro->ordenes()->exists() || $registro->licencias()->exists() || $registro->seguimientos()->exists();

        return $tieneHistorial
            ? 'No se puede eliminar: tiene órdenes, licencias o solicitudes. Márquelo como inactivo.'
            : null;
    }
}
