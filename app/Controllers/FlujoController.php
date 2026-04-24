<?php
namespace App\Controllers;

use App\Models\FlujoModel;
use App\Models\VentaModel;
use App\Models\CompraModel;
use App\Models\IngresoModel;
use App\Models\EgresoModel;

class FlujoController extends BaseController
{

    protected $flujoModel;

public function index()
{
        // Instanciar los modelos
        $flujoModel = new FlujoModel();
        $ventaModel = new VentaModel();
        $compraModel = new CompraModel();
        $ingresoModel = new IngresoModel();
        $egresoModel = new EgresoModel();

        $this->flujoModel = new FlujoModel();
    
        // Obtener o crear el flujo de caja para el día actual
        $flujo = $flujoModel->where('fecha', date('Y-m-d'))->first();
        if (!$flujo) {
            $datos = [
                'fecha' => date('Y-m-d'),
                'saldo_inicial' => 0,
                'saldo_actual' => 0,
                'totalIngreso' => 0,
                'totalEgreso' => 0,
                'totalVenta' => 0,
                'totalCompra' => 0,
            ];
            $flujoModel->insert($datos);
            $flujo = $flujoModel->where('fecha', date('Y-m-d'))->first();
        }

        // Verificar si el formulario para agregar saldo fue enviado
        if ($this->request->getPost('in_monto') && $this->request->getPost('id_caja')) {
            // Obtener los datos del formulario
            $idCaja = $this->request->getPost('id_caja');
            $montoAdicional = $this->request->getPost('in_monto');

            // Validar datos
            if (!is_numeric($montoAdicional)) {
                return redirect()->back()->with('error', 'Monto inválido. Por favor, verifica e intenta nuevamente.');
            }

            // Obtener el flujo de caja
            $flujo = $flujoModel->find($idCaja);
            if (!$flujo) {
                return redirect()->back()->with('error', 'Flujo de caja no encontrado.');
            }

            // Actualizar saldo
            $nuevoSaldo = $flujo['saldo_actual'] + $montoAdicional;
            $flujoModel->update($idCaja, [
                'saldo_actual' => $nuevoSaldo,
            ]);

            return redirect()->to(base_url('flujo'))->with('success', 'Saldo agregado correctamente.');
        }

    
        // Obtener las transacciones del día
        $ventas = $ventaModel->where('ven_fecha', date('Y-m-d'))->findAll();
        $compras = $compraModel->where('com_fecha', date('Y-m-d'))->findAll();
        $ingresos = $ingresoModel->where('in_fecha', date('Y-m-d'))->findAll();
        $egresos = $egresoModel->where('eg_fecha', date('Y-m-d'))->findAll();
    
        // Calcular los totales de ingresos, egresos, ventas y compras
        // Calcular los totales de ingresos, egresos, ventas y compras
// Calcular los totales de ingresos, egresos, ventas y compras
$totalVentas = array_sum(array_column($ventas, 'ven_total')); // Suma todos los valores de ven_total
$totalCompras = array_sum(array_column($compras, 'com_total'));
$totalIngresos = array_sum(array_column($ingresos, 'in_monto'));
$totalEgresos = array_sum(array_column($egresos, 'eg_monto'));

// Calcular el nuevo saldo
$nuevoSaldo = $flujo['saldo_inicial'] + $totalIngresos - $totalEgresos + $totalVentas - $totalCompras;

// Actualizar la tabla flujo con los nuevos totales
$flujoModel->update($flujo['id_caja'], [
    'totalIngreso' => $totalIngresos,
    'totalEgreso' => $totalEgresos,
    'totalVenta' => $totalVentas, // Aquí se pasa el total de ven_total al campo totalVenta
    'totalCompra' => $totalCompras,
    'saldo_actual' => $nuevoSaldo,
]);


    
        // Preparar datos para la vista
        $data = [
            'flujo' => $flujo,
            'transacciones' => array_merge(
                array_map(fn($v) => array_merge($v, ['tipo' => 'Venta']), $ventas),
                array_map(fn($c) => array_merge($c, ['tipo' => 'Compra']), $compras),
                array_map(fn($i) => array_merge($i, ['tipo' => 'Ingreso']), $ingresos),
                array_map(fn($e) => array_merge($e, ['tipo' => 'Egreso']), $egresos)
            ),
            'totalVenta' => $totalVentas,
            'totalCompra' => $totalCompras,
            'totalIngreso' => $totalIngresos,
            'totalEgreso' => $totalEgresos,
            'saldo_actual' => $nuevoSaldo,
            'recursos' => [
                'bootstrapCss' => base_url('assets/css/bootstrap.min.css'),
                'bootstrapJs' => base_url('assets/js/bootstrap.bundle.min.js'),
            ],
        ];
    
        // Cargar las vistas
        echo view('header', $data);
        echo view('flujo/flujo', $data);
        echo view('footer');
    }
    
    public function agregarSaldo()
{
    // Instanciar el modelo
    $flujoModel = new FlujoModel();

    // Obtener el ID del flujo desde el formulario
    $idCaja = $this->request->getPost('id_caja');
    $montoAdicional = $this->request->getPost('in_monto');

    // Validar datos
    if (!$idCaja || !$montoAdicional || !is_numeric($montoAdicional)) {
        return redirect()->back()->with('error', 'Datos inválidos. Por favor, verifica e intenta nuevamente.');
    }

    // Obtener el flujo de caja
    $flujo = $flujoModel->find($idCaja);
    if (!$flujo) {
        return redirect()->back()->with('error', 'Flujo de caja no encontrado.');
    }

    // Si ya existe saldo inicial, se actualiza
    $nuevoSaldo = $flujo['saldo_inicial'] + $montoAdicional;

    // Actualizar saldo inicial
    $flujoModel->update($idCaja, [
        'saldo_inicial' => $nuevoSaldo,
        'saldo_actual' => $nuevoSaldo, // Asumir que el saldo actual también se actualiza en el mismo momento
    ]);

    return redirect()->to(base_url('flujo'))->with('success', 'Saldo inicial agregado correctamente.');
}

public function eliminar($id_caja)
{
    // Usar helper model() para cargar el modelo
    $flujoModel = model(FlujoModel::class);
    $ventaModel = model(VentaModel::class);
    $compraModel = model(CompraModel::class);
    $ingresoModel = model(IngresoModel::class);
    $egresoModel = model(EgresoModel::class);

    // Verificar si el flujo de caja existe
    $flujo = $flujoModel->find($id_caja);
    if (!$flujo) {
        session()->setFlashdata('error', 'Flujo de caja no encontrado.');
        return redirect()->to('/flujo');
    }

    // Ahora, obtenemos las transacciones relacionadas con el flujo
    $venta = $ventaModel->find($id_caja);
    $compra = $compraModel->find($id_caja);
    $ingreso = $ingresoModel->find($id_caja);
    $egreso = $egresoModel->find($id_caja);

    // Ajustar el saldo actual según el tipo de transacción eliminada
    $montoAjustado = 0;

    if ($venta) {
        // Si es una venta, restamos el total de la venta
        $montoAjustado = $venta['ven_total'];
        $flujoModel->update($flujo['id_caja'], [
            'saldo_actual' => $flujo['saldo_actual'] - $montoAjustado
        ]);
        $ventaModel->delete($venta['id_venta']);
        session()->setFlashdata('success', 'Venta eliminada y saldo ajustado.');
    } elseif ($compra) {
        // Si es una compra, sumamos el total de la compra
        $montoAjustado = $compra['com_total'];
        $flujoModel->update($flujo['id_caja'], [
            'saldo_actual' => $flujo['saldo_actual'] + $montoAjustado
        ]);
        $compraModel->delete($compra['id_compra']);
        session()->setFlashdata('success', 'Compra eliminada y saldo ajustado.');
    } elseif ($ingreso) {
        // Si es un ingreso, restamos el monto
        $montoAjustado = $ingreso['in_monto'];
        $flujoModel->update($flujo['id_caja'], [
            'saldo_actual' => $flujo['saldo_actual'] - $montoAjustado
        ]);
        $ingresoModel->delete($ingreso['id_ingreso']);
        session()->setFlashdata('success', 'Ingreso eliminado y saldo ajustado.');
    } elseif ($egreso) {
        // Si es un egreso, sumamos el monto
        $montoAjustado = $egreso['eg_monto'];
        $flujoModel->update($flujo['id_caja'], [
            'saldo_actual' => $flujo['saldo_actual'] + $montoAjustado
        ]);
        $egresoModel->delete($egreso['id_egreso']);
        session()->setFlashdata('success', 'Egreso eliminado y saldo ajustado.');
    } else {
        // Si no se encuentra ninguna transacción asociada
        session()->setFlashdata('error', 'No se encontró una transacción asociada a este flujo.');
    }

    // Redirigir de vuelta a la página de flujo
    return redirect()->to('/flujo');
}


}

