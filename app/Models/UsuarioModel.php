<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    public $table      = 'usuario';
    protected $primaryKey = 'id_usuario';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    [
'usu_nombre',
'usu_password',
'TRABAJADOR_id_trabajador'
];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [

        'usu_nombre' => 'required',
        'usu_password' => 'required',
    ];
    protected $validationMessages   = [

        'usu_nombre' => ['required' => 'El campo de usuario es obligatorio'],
        'usu_password' => ['required' => 'La contraseña es obligatoria']
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}