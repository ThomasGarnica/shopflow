<?php

namespace App\Models;

use CodeIgniter\Model;

class FlujoModel extends Model {

    protected $table      = 'flujo';
    protected $primaryKey = 'id_caja';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'fecha',
        'saldo_inicial',
        'totalIngreso',
        'totalEgreso',
        'totalVenta',
        'totalCompra',
        'saldo_actual'
    ];

    public function actualizarTotalCompra($nuevoTotal)
    {
        return $this->update(1, ['totalCompra' => $nuevoTotal]); 
    }

    public function obtenerTotalCompra()
    {
        return $this->find(1)['totalCompra'] ?? 0;
    }
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

}
