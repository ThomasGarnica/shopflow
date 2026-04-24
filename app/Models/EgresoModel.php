<?php

namespace App\Models;

use CodeIgniter\Model;

class EgresoModel extends Model {

    protected $table      = 'egreso';
    protected $primaryKey = 'id_egreso';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'eg_monto',
        'eg_fecha',
        'eg_descripcion'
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
