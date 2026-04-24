<?php

namespace App\Controllers;

use App\Models\IngresoModel;
use App\Models\FlujoModel;

class IngresoController extends BaseController
{
    public function index()
    {
        // Instanciar el modelo de ingresos
        $ingresoModel = new IngresoModel();
        $ingresos = $ingresoModel->findAll();

        // Preparar los datos para las vistas
        $data = [
            'ingresos' => $ingresos,
            'recursos' => [
                'bootstrapCss' => base_url('assets/css/bootstrap.min.css'),
                'bootstrapJs' => base_url('assets/js/bootstrap.bundle.min.js'),
            ],
        ];

        // Cargar vistas
        echo view('header', $data);
        echo view('flujo/ingreso', $data);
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
        $ingresoModel = new IngresoModel();
        $flujoModel = new FlujoModel();

        // Recoger datos del formulario
        $data = [
            'in_fecha' => $this->request->getPost('in_fecha'),
            'in_monto' => $this->request->getPost('in_monto'),
            'in_descripcion' => $this->request->getPost('in_descripcion'),
        ];

        // Validar datos del formulario
        if (empty($data['in_fecha']) || empty($data['in_monto']) || empty($data['in_descripcion'])) {
            return redirect()->back()->with('error', 'Todos los campos son obligatorios.')->withInput();
        }

        // Insertar el nuevo ingreso
        $ingresoModel->insert($data);

        // Obtener el flujo de caja para la fecha
        $flujo = $flujoModel->where('fecha', $data['in_fecha'])->first();

        if ($flujo) {
            // Si existe el flujo, actualizar el saldo actual sumando el monto del ingreso
            $nuevoSaldo = $flujo['saldo_actual'] + $data['in_monto'];
            $flujoModel->update($flujo['id_caja'], ['saldo_actual' => $nuevoSaldo]);
        } else {
            // Si no existe, crear un flujo de caja para el día
            $flujoData = [
                'fecha' => $data['in_fecha'],
                'saldo_inicial' => 0,
                'saldo_actual' => $data['in_monto'], // El saldo inicial es igual al monto del ingreso
            ];
            $flujoModel->insert($flujoData);
        }

        // Agregar mensaje de éxito
        session()->setFlashdata('success', 'Ingreso agregado correctamente.');
        return redirect()->to(base_url('flujo/ingreso'));
    }

    public function eliminar($id)
{
    $ingresoModel = new IngresoModel();
    $flujoModel = new FlujoModel();

    // Buscar el ingreso a eliminar
    $ingreso = $ingresoModel->find($id);

    if (!$ingreso) {
        // Si no se encuentra el ingreso, redirigir con mensaje de error
        session()->setFlashdata('error', 'El ingreso no existe.');
        return redirect()->to(base_url('flujo/ingreso'));
    }

    // Iniciar transacción
    $db = \Config\Database::connect();
    $db->transStart();

    // Eliminar el ingreso
    $ingresoModel->delete($id);

    // Buscar el flujo de caja asociado a la fecha del ingreso
    $flujo = $flujoModel->where('fecha', $ingreso['in_fecha'])->first();

    if ($flujo) {
        // Actualizar el saldo actual restando el monto del ingreso eliminado
        $nuevoSaldo = $flujo['saldo_actual'] - $ingreso['in_monto'];

        if ($nuevoSaldo < 0) {
            // Si el saldo actual queda negativo, emitir una advertencia
            session()->setFlashdata('warning', 'El saldo del flujo de caja ha quedado negativo.');
        }

        $flujoModel->update($flujo['id_caja'], ['saldo_actual' => $nuevoSaldo]);
    }

    // Finalizar la transacción
    $db->transComplete();

    if ($db->transStatus() === false) {
        // Si hay un error en la transacción
        session()->setFlashdata('error', 'Hubo un problema al eliminar el ingreso.');
    } else {
        // Mensaje de éxito
        session()->setFlashdata('success', 'Ingreso eliminado correctamente.');
    }

    return redirect()->to(base_url('flujo/ingreso'));
}

}
