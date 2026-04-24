<?php

namespace App\Models;

use CodeIgniter\Model;

class DetalleVentaModel extends Model {

    protected $table      = 'detalle_venta';
    protected $primaryKey = 'id_detalle';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['deven_codigo',
    'deven_cantidad',
    'deven_precio',
    'deven_descuento',
    'VENTA_id_venta',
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