<?php

namespace App\Models;

use CodeIgniter\Model;

class ProveedorModel extends Model {

    protected $table      = 'proveedor';
    protected $primaryKey = 'id_proveedor';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['pro_rut',
    'pro_nombre',
    'pro_apellido',
    'pro_direccion',
    'pro_telefono',
    'pro_email',
    'pro_giro',
    'CIUDAD_id_ciudad'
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