<?php

namespace App\Models;

use CodeIgniter\Model;

class FlujoVentaModel extends Model {

    protected $table      = 'flujo_venta';
    protected $primaryKey = 'id_flujo_Venta';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['VENTA_id_venta',
    'FLUJO_id_caja'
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