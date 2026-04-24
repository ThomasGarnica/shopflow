<?php

namespace App\Controllers;

use App\Models\EgresoModel;
use App\Models\FlujoModel;

class EgresoController extends BaseController
{
    public function index()
    {
        // Instanciar el modelo de egresos
        $egresoModel = new EgresoModel();
        $egresos = $egresoModel->findAll();

        // Preparar los datos para las vistas
        $data = [
            'egresos' => $egresos,
            'recursos' => [
                'bootstrapCss' => base_url('assets/css/bootstrap.min.css'),
                'bootstrapJs' => base_url('assets/js/bootstrap.bundle.min.js'),
            ],
        ];

        // Cargar vistas
        echo view('header', $data);
        echo view('flujo/egreso', $data);
        echo view('footer');
    }

    public function agregar()
    {
        // Datos para la vista de agregar
        $data = [
            'recursos' => [
                'bootstrapCss' => base_url('assets/css/bootstrap.min.css'),
                'bootstrapJs' => base_url('assets/js/bootstrap.bundle.min.js'),
            ],
        ];

        return view('header', $data) . view('flujo/insertar', $data) . view('footer');
    }

    public function insertar()
    {
        // Validar datos del formulario
        $fecha = $this->request->getPost('eg_fecha');
        $monto = $this->request->getPost('eg_monto');
        $descripcion = $this->request->getPost('eg_descripcion');

        if (empty($fecha) || empty($monto) || empty($descripcion)) {
            return redirect()->back()->with('error', 'Todos los campos son obligatorios.')->withInput();
        }

        // Instanciar los modelos de egresos y flujo
        $egresoModel = new EgresoModel();
        $flujoModel = new FlujoModel();

        // Insertar el egreso
        $dataEgreso = [
            'eg_fecha' => $fecha,
            'eg_monto' => $monto,
            'eg_descripcion' => $descripcion,
        ];

        if ($egresoModel->insert($dataEgreso)) {
            // Obtener el flujo de caja para la fecha
            $flujo = $flujoModel->where('fecha', $fecha)->first();

            if ($flujo) {
                // Si existe el flujo, actualizar el saldo actual restando el monto del egreso
                $nuevoSaldo = $flujo['saldo_actual'] - $monto;
                $flujoModel->update($flujo['id_caja'], ['saldo_actual' => $nuevoSaldo]);
            } else {
                // Si no existe, crear un flujo de caja para el día
                $flujoData = [
                    'fecha' => $fecha,
                    'saldo_inicial' => 0,
                    'saldo_actual' => -$monto, // El saldo inicial es igual al monto del egreso
                ];
                $flujoModel->insert($flujoData);
            }

            return redirect()->to(base_url('flujo/egreso'))->with('success', 'Egreso guardado correctamente.');
        } else {
            return redirect()->back()->with('error', 'Error al guardar el egreso.');
        }
    }

    public function eliminar($id_egreso)
{
    // Instanciar el modelo de egresos
    $egresoModel = new EgresoModel();
    $flujoModel = new FlujoModel();

    // Buscar el egreso por su ID
    $egreso = $egresoModel->find($id_egreso);

    if ($egreso) {
        // Eliminar el egreso
        if ($egresoModel->delete($id_egreso)) {
            // Actualizar el flujo de caja correspondiente
            $flujo = $flujoModel->where('fecha', $egreso['eg_fecha'])->first();

            if ($flujo) {
                // Sumar el monto eliminado al saldo actual
                $nuevoSaldo = $flujo['saldo_actual'] + $egreso['eg_monto'];
                $flujoModel->update($flujo['id_caja'], ['saldo_actual' => $nuevoSaldo]);
            }

            // Mensaje de éxito
            session()->setFlashdata('success', 'Egreso eliminado correctamente.');
        } else {
            // Mensaje de error al eliminar
            session()->setFlashdata('error', 'Error al eliminar el egreso.');
        }
    } else {
        // Mensaje de error si no se encuentra el egreso
        session()->setFlashdata('error', 'Egreso no encontrado.');
    }

    // Redirigir a la vista de egresos
    return redirect()->to(base_url('flujo/egreso'));
}

}
