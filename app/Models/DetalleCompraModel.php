<?php

namespace App\Models;

use CodeIgniter\Model;

class DetalleCompra extends Model {

    protected $table      = 'detalle_compra';
    protected $primaryKey = 'id_detalle_compra';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['decom_codigo',
    'decom_cantidad',
    'decom_precio',
    'decom_costo_unitario',
    'COMPRA_id_compra',
    'PRODUCTO_id_producto'
];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';


}