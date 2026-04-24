<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentoModel extends Model {

    protected $table      = 'documento';
    protected $primaryKey = 'id_documento';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['doc_fecha',
    'DOCUMENTO_INGRESO_id_doc_ingreso',
    'DOCUMENTO_EGRESO_id_doc_egreso'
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