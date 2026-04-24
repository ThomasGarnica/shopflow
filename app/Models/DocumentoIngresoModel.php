<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentoIngresoModel extends Model {

    protected $table      = 'documento_ingreso';
    protected $primaryKey = 'id_doc_ingreso';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    [ 'doc_ingre_nombre',
    'doc_ingre_ruta',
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