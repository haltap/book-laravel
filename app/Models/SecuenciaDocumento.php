<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecuenciaDocumento extends Model
{
    public const CREATED_AT = 'fechaCreacion';

    public const UPDATED_AT = 'fechaActualizacion';

    public const CLIENTES = 'CLI';

    public const ORDENES = 'ORD';

    public const FACTURAS = 'FAC';

    public const REPOSICIONES = 'REP';

    public const SOLICITUDES = 'SOL';

    public const LICENCIAS = 'LIC';

    protected $table = 'secuenciasDocumento';

    protected $primaryKey = 'secuenciaDocumentoId';

    protected $fillable = ['codigo', 'nombre', 'prefijo', 'longitudNumero', 'siguienteNumero'];
}
