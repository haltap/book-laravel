<?php

namespace App\Catalogos;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Factura;
use App\Models\Cliente;
use App\Models\SecuenciaDocumento;
use App\Models\User;
use App\Services\NumeracionService;
use App\Support\Busqueda;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        Busqueda::aplicar($consulta, $texto, ['nombreCompleto', 'codigo', 'correo', 'rtnIdentidad'], []);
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

    public function avatar(Model $registro): ?string
    {
        $usuario = $registro->usuario;

        return $usuario?->foto ? route('clientes.foto', ['cliente' => $registro->clienteId, 'v' => $usuario->updated_at?->timestamp]) : null;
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
            // El correo es el usuario del cliente: se fija al crear la ficha y después no se cambia.
            ['nombre' => 'correo', 'etiqueta' => 'Correo electrónico', 'tipo' => 'email', 'requerido' => $registro === null,
                ...($registro ? ['bloqueado' => true, 'nota' => 'no se puede cambiar', 'ayuda' => 'Es el usuario con el que el cliente inicia sesión.'] : [])],
            ['nombre' => 'rtnIdentidad', 'etiqueta' => 'RTN o identidad', 'tipo' => 'text', 'ayuda' => '13 o 14 dígitos.'],
            ['nombre' => 'telefono', 'etiqueta' => 'Teléfono', 'tipo' => 'text', 'max' => 20, 'ayuda' => 'Solo números, espacios, + - ( ).'],
            $this->campoEstado(),
            ['nombre' => 'direccionEnvio', 'etiqueta' => 'Dirección de envío', 'tipo' => 'textarea', 'max' => 255],
        ];
    }

    public function reglas(?Model $registro): array
    {
        return [
            'nombreCompleto' => ['required', 'string', 'max:150'],
            // Al editar se descarta lo que se envíe, también desde la API.
            'correo' => $registro ? ['exclude'] : ['required', 'email', 'max:150', $this->unico('correo', $registro)],
            'rtnIdentidad' => ['nullable', 'regex:/^[0-9]{13,14}$/', $this->unico('rtnIdentidad', $registro)],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+()\s-]{8,20}$/'],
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

    /** El historial no lo impide; solo un pedido a medias. */
    public function motivoNoEliminar(Model $registro): ?string
    {
        $abierto = $registro->ordenes()
            ->whereHas('estado', fn ($q) => $q->whereIn('codigo', [EstadoOrden::PENDIENTE, EstadoOrden::CONFIRMADA]))->exists();

        return $abierto ? 'No se puede retirar todavía: tiene pedidos pendientes o confirmados sin facturar. Termínelos o anúlelos primero.' : null;
    }

    public function estadisticas(): array
    {
        return [
            ['Clientes', Cliente::count(), 'users', 'Cuentas registradas'],
            ['Activos', Cliente::whereHas('estado', fn ($q) => $q->where('codigo', EstadoRegistro::ACTIVO))->count(), 'check-circle', 'Pueden comprar'],
            ['Con pedidos', Cliente::has('ordenes')->count(), 'shopping-bag', 'Han comprado o pedido'],
            ['Retirados', Cliente::onlyTrashed()->count(), 'archive-box', 'Quedan como historial'],
        ];
    }

    public function avisoRetiro(): string
    {
        return 'Se borra su cuenta de acceso: no podrá entrar ni leer sus libros, y el correo quedará libre. Sus facturas quedan como historial.';
    }

    public function consejos(): array
    {
        return [
            'El correo es su usuario en la tienda y no se repite.',
            'El RTN o la identidad se copia en sus facturas.',
            'La dirección de envío se propone al crear un pedido.',
        ];
    }

    /**
     * Sus favoritos y listas de espera salen con él y su cuenta de acceso se borra, así que
     * el correo queda libre para registrarse de cero. La ficha, los pedidos y las facturas
     * permanecen como historial (borrado suave).
     */
    public function eliminar(Model $registro): void
    {
        DB::transaction(function () use ($registro) {
            parent::eliminar($registro);
            $registro->seguimientos()->get()->each->delete();
            $this->borrarCuentas($registro);
        });
    }

    /** Las cuentas de administrador nunca se tocan. */
    private function borrarCuentas(Cliente $cliente): void
    {
        $cuentas = User::where(fn (Builder $q) => $q->where('clienteId', $cliente->clienteId)->orWhere('email', $cliente->correo))
            ->get()->reject(fn (User $u) => $u->esAdmin());
        if ($cuentas->isEmpty() && User::where('email', $cliente->correo)->exists()) {
            return; // el correo es de un administrador: la ficha lo conserva
        }

        foreach ($cuentas as $cuenta) {
            $cuenta->tokens()->delete();
            DB::table('password_reset_tokens')->where('email', $cuenta->email)->delete();
            if ($foto = $cuenta->foto) {
                DB::afterCommit(fn () => Storage::disk('local')->delete($foto));
            }
            $cuenta->delete();
        }

        // El correo es único entre fichas: la retirada lo marca para que pueda volver a usarse.
        $cliente->correo = Str::limit("retirado{$cliente->clienteId}.{$cliente->correo}", 150, '');
        $cliente->save();
    }
}
