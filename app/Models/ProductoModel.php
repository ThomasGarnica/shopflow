<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table      = 'producto';
    protected $primaryKey = 'id_producto';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = 
    ['pro_nombre',
    'pro_precio',
    'pro_cantidad',
    'pro_stock',
    'pro_descripcion',
    'TIPO_PRODUCTO_id_tipo_producto',
    'BODEGA_id_bodega'];

    public function getProductos()
    {
        return $this->findAll(); // Devuelve todos los productos
    }

    // Función para buscar productos por nombre
    public function searchProductos($searchTerm)
{
    return $this->like('pro_nombre', $searchTerm) // Busca el término en el nombre del producto
                ->findAll();  // Devuelve los productos encontrados
}

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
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