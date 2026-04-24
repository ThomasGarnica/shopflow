<?php

namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\DetalleVentaModel;
use App\Models\ClienteModel;
use App\Models\TipoPagoModel;
use App\Models\TrabajadorModel;
use App\Models\TipoComprobanteModel;
use App\Models\IngresoModel;
use App\Models\ProductoModel;
use App\Models\FlujoModel;
use CodeIgniter\API\ResponseTrait;

class VentaController extends BaseController
{
    use ResponseTrait; 
    
    protected $clienteModel;
    protected $productos;
    protected $ventaModel;
    protected $ingresoModel; 
    protected $detalleVentaModel;
    protected $tiposPagoModel;

    protected $tipoComprobanteModel;
    protected $flujo;

    public function __construct()
    {
        $this->clienteModel = new ClienteModel();
        $this->productos = new ProductoModel(); 
        $this->ventaModel = new VentaModel();
        $this->detalleVentaModel = new DetalleVentaModel();
        $this->ingresoModel = new IngresoModel();
        $this->tiposPagoModel = new TipoPagoModel();
        $this->tipoComprobanteModel = new TipoComprobanteModel();
        $this->flujo = new FlujoModel();
    }

    public function index()
{
    $tipocomprobante = $this->tipoComprobanteModel->findAll();

    $ventas = $this->ventaModel->select('venta.*, cli.cli_nombre as cliente, tp.ti_pag_nombre as tipo_pago, tc.com_nombre as tipo_comprobante, tra.tra_nombre as trabajador')
    ->join('cliente as cli', 'cli.id_cliente = venta.CLIENTE_id_cliente')
    ->join('tipo_pago as tp', 'tp.id_tipo_pago = venta.TIPO_PAGO_id_tipo_pago') 
    ->join('tipo_comprobante as tc', 'tc.id_tipo_comprobante = venta.TIPO_COMPROBANTE_id_tipo_comprobante')
    ->join('trabajador as tra', 'tra.id_trabajador = venta.TRABAJADOR_id_trabajador') 
    ->findAll();

    $data = [
        'ventas' => $ventas,
        'clientes' => $this->clienteModel->findAll(),
        'tipos_pago' => $this->tiposPagoModel->findAll(),
        'tipos_comprobante' => (new TipoComprobanteModel())->findAll(),
        'trabajadores' => (new TrabajadorModel())->findAll(),
    ];

    echo view('header', $data);
    echo view('venta/venta', $data);
    echo view('footer');
}

    public function obtenerProductos()
    {
        $productos = $this->productos->findAll();
        return $this->respond($productos);
    }

    public function buscarProductos()
    {
        $searchTerm = $this->request->getGet('q');

        if ($searchTerm) {
            $productos = $this->productos
                ->select('id_producto, pro_nombre, pro_precio')
                ->like('pro_nombre', $searchTerm, 'both')
                ->findAll();
        } else {
            $productos = $this->productos->select('id_producto, pro_nombre, pro_precio')->findAll();
        }

        return $this->response->setJSON($productos);
    }

    public function nuevaventa()
    {
        $productos = $this->productos->findAll();

        $data = [
            'clientes' => $this->clienteModel->findAll(),
            'tipos_pago' => $this->tiposPagoModel->findAll(),
            'tipos_comprobante' => (new TipoComprobanteModel())->findAll(),
            'trabajadores' => (new TrabajadorModel())->findAll(),
            'productos' => json_encode($productos),
        ];

        echo view('header', $data);
        echo view('venta/nuevaventa', $data);
        echo view('footer');
    }

    public function guardar()
{
    // Obtener los datos del formulario
    $subtotal = floatval($this->request->getPost('ven_subtotal'));

    // Calcular el IVA (por ejemplo, 19%)
    $iva = $subtotal * 0.19;

    // Calcular el total (subtotal + IVA)
    $total = $subtotal + $iva;

    // Guardar la venta principal con el IVA y el total
    $venta_data = [
        'ven_fecha' => $this->request->getPost('ven_fecha'),
        /*'ven_folio' => $this->request->getPost('ven_folio'),*/
        'ven_subtotal' => $subtotal,
        'ven_iva' => $iva,  // Guardar el IVA
        'ven_total' => $total,  // Guardar el total
        'CLIENTE_id_cliente' => $this->request->getPost('CLIENTE_id_cliente'),
        'TIPO_PAGO_id_tipo_pago' => $this->request->getPost('TIPO_PAGO_id_tipo_pago'),
        'TIPO_COMPROBANTE_id_tipo_comprobante' => $this->request->getPost('TIPO_COMPROBANTE_id_tipo_comprobante'),
        'TRABAJADOR_id_trabajador' => $this->request->getPost('TRABAJADOR_id_trabajador'),
    ];

    // Guardar la venta en la tabla ventas
    $venta_id = $this->ventaModel->insert($venta_data);

    // Redirigir después de guardar la venta
    return redirect()->to(base_url('venta'));
}



    public function obtenerCliente($id_cliente)
    {
        $cliente = $this->clienteModel->find($id_cliente);


        if (!$cliente) {
            return $this->response->setJSON(['error' => 'Cliente no encontrado']);
        }

        return $this->response->setJSON([
            'cli_rut' => $cliente['cli_rut'],
            'cli_nombre' => $cliente['cli_nombre'],
            'cli_apellido' => $cliente['cli_apellido'],
            'cli_direccion' => $cliente['cli_direccion'],
            'cli_numero' => $cliente['cli_numero'],
            'CIUDAD_id_ciudad' => $cliente['CIUDAD_id_ciudad'],
        ]);
    }

    public function eliminar($id_venta)
{
    // Cargar la base de datos
    $db = \Config\Database::connect();
    
    // Iniciar transacción para asegurar que todas las eliminaciones se hagan de manera segura
    $db->transStart();

    // Eliminar la venta principal
    $ventaBuilder = $db->table('venta');
    $ventaBuilder->delete(['id_venta' => $id_venta]);

    // Confirmar la transacción
    $db->transComplete();

    // Verificar si la transacción fue exitosa
    if ($db->transStatus() === FALSE) {
        // Si hubo un error, revertir los cambios
        $db->transRollback();
        return redirect()->to(base_url('venta'))->with('error', 'Hubo un problema al eliminar la venta.');
    } else {
        // Si todo fue exitoso, confirmar los cambios
        return redirect()->to(base_url('venta'))->with('success', 'Venta eliminada correctamente.');
    }

}
}