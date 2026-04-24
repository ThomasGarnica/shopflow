<?php

namespace App\Models;

use CodeIgniter\Model;

class IngresoModel extends Model {

    protected $table      = 'ingreso';
    protected $primaryKey = 'id_ingreso';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['in_fecha',
    'in_monto',
    'in_descripcion'];

    
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';


}