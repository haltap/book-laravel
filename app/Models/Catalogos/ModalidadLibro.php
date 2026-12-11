<?php

namespace App\Models\Catalogos;

class ModalidadLibro extends ModeloCatalogo
{
    public const FISICA = 'FISICA';

    public const DIGITAL = 'DIGITAL';

    protected $table = 'modalidadesLibro';

    protected $primaryKey = 'modalidadLibroId';
}
