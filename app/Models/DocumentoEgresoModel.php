<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentoEgresoModel extends Model {

    protected $table      = 'documento_egreso';
    protected $primaryKey = 'id_doc_egreso';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['doc_egre_nombre',
    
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