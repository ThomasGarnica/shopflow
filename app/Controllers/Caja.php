<?php

namespace App\Controllers;

use App\Models\IngresoModel;
use App\Models\EgresoModel;

class Caja extends BaseController
{
    protected $ingresoModel;
    protected $egresoModel;

    public function __construct()
    {
        $this->ingresoModel = new IngresoModel();
        $this->egresoModel = new EgresoModel();
    }

    public function index()
    {
        $ingresos = $this->ingresoModel->obtenerIngresos();
        $egresos = $this->egresoModel->obtenerEgresos();
        $saldo = $this->ingresoModel->calcularTotalIngresos() - $this->egresoModel->calcularTotalEgresos();

        return view('flujo_caja', [
            'ingresos' => $ingresos,
            'egresos' => $egresos,
            'saldo' => $saldo,
        ]);
    }

    public function registrarIngreso()
    {
        $data = $this->request->getPost();
        $this->ingresoModel->registrarIngreso($data);

        return redirect()->to('/caja');
    }

    public function registrarEgreso()
    {
        $data = $this->request->getPost();
        $this->egresoModel->registrarEgreso($data);

        return redirect()->to('/caja');
    }
}
