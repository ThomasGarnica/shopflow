<?php

namespace App\Models;

use CodeIgniter\Model;

class FlujoIngresoModel extends Model {

    protected $table      = 'flujo_ingreso';
    protected $primaryKey = 'id_caja_ingreso';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['INGRESO_id_ingreso',
    'CAJA_id_caja',
    'VENTA_id_venta'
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