<?php

namespace App\Models;

use CodeIgniter\Model;

class FlujoEgresoModel extends Model {

    protected $table      = 'flujo_egreso';
    protected $primaryKey = 'id_caja_egreso';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    [
    'EGRESO_id_egreso',
    'CAJA_id_caja'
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