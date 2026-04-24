<?php

namespace App\Models;

use CodeIgniter\Model;

class BodegaModel extends Model {

    protected $table      = 'bodega';
    protected $primaryKey = 'id_bodega';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['bod_nombre',
    'bod_capacidad',
    'bod_ubicacion'];

    public function getBodegas() {
        return $this->db->table('bodega')->get()->getResultArray();  // Esto devuelve un array asociativo
    }
    

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';


}