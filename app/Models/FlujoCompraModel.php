<?php

namespace App\Models;

use CodeIgniter\Model;

class FlujoCompraModel extends Model {

    protected $table      = 'flujo_compra';
    protected $primaryKey = 'id_flujo_compra';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    [ 'FLUJO_id_caja',
    'COMPRA_id_compra'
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