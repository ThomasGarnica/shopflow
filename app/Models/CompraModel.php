<?php

namespace App\Models;

use CodeIgniter\Model;

class CompraModel extends Model
{
    protected $table = 'compra';
    protected $primaryKey = 'id_compra';
    protected $allowedFields = [
        'com_folio', 'com_fecha', 'com_subtotal', 'com_iva', 'com_total', 
        'PROVEEDOR_id_proveedor', 'TIPO_PAGO_id_tipo_pago', 'TRABAJADOR_id_trabajador', 
        'DOCUMENTO_INGRESO_id_doc_ingreso'
    ];

    public function obtenerCompraPorId($id_compra)
    {
        return $this->find($id_compra);
    }
    protected $returnType = 'array';
}
