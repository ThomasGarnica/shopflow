<?php

namespace App\Models;

use CodeIgniter\Model;

class SeccionModel extends Model {

    protected $table      = 'seccion';
    protected $primaryKey = 'id_seccion';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['sec_nombre',
    'BODEGA_id_bodega'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';


}