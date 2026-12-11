<?php

namespace Database\Seeders;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoLicencia;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\EstadoReposicion;
use App\Models\Catalogos\FormatoLibro;
use App\Models\Catalogos\MetodoPago;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Catalogos\ModeloCatalogo;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\SecuenciaDocumento;
use Illuminate\Database\Seeder;

/**
 * Datos de referencia que el sistema necesita para funcionar (no son de prueba).
 * updateOrCreate permite ejecutarlo varias veces sin duplicar registros.
 */
class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        $this->cargar(EstadoRegistro::class, [
            ['ACTIVO', 'Activo', 'Registro habilitado para operar'],
            ['INACTIVO', 'Inactivo', 'Registro deshabilitado; se conserva por historial'],
        ]);

        foreach ([
            ['FISICO', 'Físico', 'Solo ejemplar impreso', true, false],
            ['DIGITAL', 'Digital', 'Solo archivo PDF o libro electrónico', false, true],
            ['HIBRIDO', 'Híbrido', 'Disponible impreso y digital', true, true],
        ] as [$codigo, $nombre, $descripcion, $fisico, $digital]) {
            FormatoLibro::updateOrCreate(['codigo' => $codigo], [
                'nombre' => $nombre, 'descripcion' => $descripcion,
                'permiteFisico' => $fisico, 'permiteDigital' => $digital,
            ]);
        }

        $this->cargar(ModalidadLibro::class, [
            ['FISICA', 'Compra física', 'Ejemplar impreso; descuenta existencias'],
            ['DIGITAL', 'Compra digital', 'Habilita una licencia de lectura en línea'],
        ]);

        $this->cargar(EstadoOrden::class, [
            ['PENDIENTE', 'Pendiente', 'Orden en preparación; su detalle se puede editar'],
            ['CONFIRMADA', 'Confirmada', 'Existencias reservadas; lista para facturar'],
            ['FACTURADA', 'Facturada', 'Tiene una factura vigente'],
            ['ENVIADA', 'Enviada', 'Ejemplares físicos despachados'],
            ['ENTREGADA', 'Entregada', 'Orden completada'],
            ['CANCELADA', 'Cancelada', 'Orden anulada; existencias devueltas'],
        ]);

        $this->cargar(EstadoFactura::class, [
            ['EMITIDA', 'Emitida', 'Factura generada, pendiente de pago'],
            ['PAGADA', 'Pagada', 'Pago registrado (simulado)'],
            ['ANULADA', 'Anulada', 'Factura sin efecto; requiere motivo'],
        ]);

        $this->cargar(MetodoPago::class, [
            ['EFECTIVO', 'Efectivo', 'Pago en caja'],
            ['TARJETA', 'Tarjeta', 'Pago con tarjeta (simulado)'],
            ['TRANSFERENCIA', 'Transferencia', 'Transferencia bancaria (simulada)'],
        ]);

        $this->cargar(EstadoReposicion::class, [
            ['BORRADOR', 'Borrador', 'Entrada en captura; no afecta existencias'],
            ['CONFIRMADA', 'Confirmada', 'Existencias sumadas al inventario'],
            ['ANULADA', 'Anulada', 'Entrada sin efecto'],
        ]);

        $this->cargar(EstadoLicencia::class, [
            ['ACTIVA', 'Activa', 'El cliente puede abrir el lector virtual'],
            ['REVOCADA', 'Revocada', 'Acceso retirado (por ejemplo, factura anulada)'],
        ]);

        $this->cargar(TipoSeguimiento::class, [
            ['FAVORITO', 'Favorito', 'Libro guardado por interés'],
            ['EN_ESPERA', 'En espera de existencias', 'Avisar por correo cuando haya existencias'],
        ]);

        $this->cargar(EstadoNotificacion::class, [
            ['PENDIENTE', 'Pendiente', 'Aún no se ha enviado correo'],
            ['NOTIFICADO', 'Notificado', 'Correo de disponibilidad enviado'],
            ['COMPRADO', 'Comprado', 'El cliente ya compró el libro'],
        ]);

        foreach ([
            [SecuenciaDocumento::CLIENTES, 'Clientes', 'CLI-', 6],
            [SecuenciaDocumento::ORDENES, 'Órdenes de venta', 'ORD-', 8],
            [SecuenciaDocumento::FACTURAS, 'Facturas', '000-001-01-', 8],
            [SecuenciaDocumento::REPOSICIONES, 'Entradas de inventario', 'REP-', 8],
            [SecuenciaDocumento::SOLICITUDES, 'Solicitudes de seguimiento', 'SOL-', 8],
            [SecuenciaDocumento::LICENCIAS, 'Licencias de lectura', 'LIC-', 8],
        ] as [$codigo, $nombre, $prefijo, $longitud]) {
            // firstOrCreate: no reinicia el contador si la secuencia ya existe.
            SecuenciaDocumento::firstOrCreate(['codigo' => $codigo], [
                'nombre' => $nombre, 'prefijo' => $prefijo, 'longitudNumero' => $longitud,
            ]);
        }
    }

    /**
     * @param  class-string<ModeloCatalogo>  $modelo
     * @param  array<int, array{0: string, 1: string, 2: string}>  $filas
     */
    private function cargar(string $modelo, array $filas): void
    {
        foreach ($filas as [$codigo, $nombre, $descripcion]) {
            $modelo::updateOrCreate(['codigo' => $codigo], ['nombre' => $nombre, 'descripcion' => $descripcion]);
        }
    }
}
