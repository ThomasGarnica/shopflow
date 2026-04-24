<?php

namespace App\Models;

use CodeIgniter\Model;

class TipoComprobanteModel extends Model {

    protected $table      = 'tipo_comprobante';
    protected $primaryKey = 'id_tipo_comprobante';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['com_nombre'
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