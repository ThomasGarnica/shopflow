<?php

namespace App\Models;

use CodeIgniter\Model;

class VentaModel extends Model
{
    protected $table = 'venta';
    protected $primaryKey = 'id_venta';
    protected $allowedFields = [
        'ven_fecha',
        'ven_folio',
        'ven_subtotal',
        'ven_iva',
        'ven_total',
        'CLIENTE_id_cliente',
        'TIPO_PAGO_id_tipo_pago',
        'TIPO_COMPROBANTE_id_tipo_comprobante',
        'TRABAJADOR_id_trabajador',
    ];
}