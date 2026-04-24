<?php

namespace App\Controllers;

use App\Models\CompraModel;
use App\Models\TipoPagoModel;
use App\Models\TrabajadorModel;
use App\Models\ProveedorModel;
use App\Models\DocumentoIngresoModel;
use App\Models\FlujoModel;

class CompraController extends BaseController
{
    protected $compraModel;
    protected $flujoModel;

    public function __construct()
    {
        $this->compraModel = new CompraModel();
        $this->flujoModel = new FlujoModel();
    }

    public function index()
    {
        $proveedorModel = new ProveedorModel();
        $tipopagoModel = new TipoPagoModel();
        $trabajadorModel = new TrabajadorModel();
        $documentoModel = new DocumentoIngresoModel();

        // Obtener los datos necesarios
        $proveedores = $proveedorModel->findAll();
        $tiposPago = $tipopagoModel->findAll();
        $trabajadores = $trabajadorModel->findAll();
        $documentos = $documentoModel->findAll();

        // Obtener las compras con los detalles relacionados
        $datosCompra = $this->compraModel
            ->select('compra.*, 
                    COALESCE(proveedor.pro_nombre, "Proveedor no disponible") AS proveedor_nombre, 
                    CONCAT(trabajador.tra_nombre, " ", trabajador.tra_apellido) AS trabajador_nombre_completo,
                    tipo_pago.ti_pag_nombre AS tipo_pago_nombre,
                    documento_ingreso.doc_ingre_nombre AS documento_ingre_nombre,
                    documento_ingreso.doc_ingre_ruta AS documento_ingre_ruta')
            ->join('proveedor', 'proveedor.id_proveedor = compra.PROVEEDOR_id_proveedor', 'left')
            ->join('trabajador', 'trabajador.id_trabajador = compra.TRABAJADOR_id_trabajador', 'left')
            ->join('tipo_pago', 'tipo_pago.id_tipo_pago = compra.TIPO_PAGO_id_tipo_pago', 'left')
            ->join('documento_ingreso', 'documento_ingreso.id_doc_ingreso = compra.DOCUMENTO_INGRESO_id_doc_ingreso', 'left')
            ->findAll();

        // Datos a pasar a la vista
        $data = [
            'datoscompra' => $datosCompra,
            'proveedores' => $proveedores,
            'datostipopago' => $tiposPago,
            'datostrabajadores' => $trabajadores,
            'datosdocumento' => $documentos,
        ];

        // Cargar las vistas
        echo view('header');
        echo view('compra/compra', $data);
        echo view('footer');
    }

    public function insertar()
    {
        $documentoIngreso = $this->request->getFile('documento_ingreso');
        $documentoId = null;

        if ($documentoIngreso && $documentoIngreso->isValid() && !$documentoIngreso->hasMoved()) {
            $path = FCPATH . 'public/uploads/';

            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }

            if ($documentoIngreso->move($path)) {
                $documentoModel = new DocumentoIngresoModel();
                $documentoData = [
                    'doc_ingre_nombre' => $documentoIngreso->getName(),
                    'doc_ingre_ruta' => 'uploads/' . $documentoIngreso->getName()
                ];

                if ($documentoModel->save($documentoData)) {
                    $documentoId = $documentoModel->getInsertID();
                } else {
                    return redirect()->back()->with('error', 'Error al guardar el documento de ingreso.');
                }
            } else {
                return redirect()->back()->with('error', 'Error al mover el archivo.');
            }
        }

        $datosCompra = [
            'com_folio' => $this->request->getPost('com_folio'),
            'com_fecha' => $this->request->getPost('com_fecha'),
            'com_subtotal' => $this->request->getPost('com_subtotal'),
            'com_iva' => $this->request->getPost('com_iva'),
            'com_total' => $this->request->getPost('com_total'),
            'PROVEEDOR_id_proveedor' => $this->request->getPost('PROVEEDOR_id_proveedor'),
            'TRABAJADOR_id_trabajador' => $this->request->getPost('TRABAJADOR_id_trabajador'),
            'TIPO_PAGO_id_tipo_pago' => $this->request->getPost('TIPO_PAGO_id_tipo_pago'),
            'DOCUMENTO_INGRESO_id_doc_ingreso' => $documentoId
        ];

        if ($this->compraModel->save($datosCompra)) {
            return redirect()->to(base_url('compra'))->with('success', 'Compra guardada correctamente.');
        } else {
            return redirect()->back()->with('error', 'Error al guardar la compra.');
        }
    }

    public function agregarCompra()
    {
        $datosCompra = $this->request->getPost();
        $this->compraModel->insert($datosCompra);

        $totalCompra = $datosCompra['com_total'];
        $this->actualizarTotalFlujo($totalCompra);

        session()->setFlashdata('success', 'Compra agregada correctamente.');
        return redirect()->to('/compra');
    }

    public function eliminarCompra($idCompra)
    {
        $compra = $this->compraModel->find($idCompra);

        if ($compra) {
            $totalCompra = $compra['com_total'];
            $this->compraModel->delete($idCompra);
            $this->actualizarTotalFlujo(-$totalCompra);

            session()->setFlashdata('success', 'Compra eliminada correctamente.');
        } else {
            session()->setFlashdata('error', 'Compra no encontrada.');
        }

        return redirect()->to('/compra');
    }

    private function actualizarTotalFlujo($montoCambio)
    {
        $totalActual = $this->flujoModel->select('totalCompra')->first()['totalCompra'] ?? 0;
        $nuevoTotalFlujo = $totalActual + $montoCambio;

        $this->flujoModel->update(1, ['totalCompra' => $nuevoTotalFlujo]);
    }

    public function eliminar($id_compra)
    {
        if (empty($id_compra)) {
            session()->setFlashdata('error', 'ID de compra inválido.');
            return redirect()->to('/compra');
        }

        $compra = $this->compraModel->find($id_compra);

        if ($compra) {
            $this->compraModel->delete($id_compra);
            session()->setFlashdata('success', 'Compra eliminada correctamente.');
        } else {
            session()->setFlashdata('error', 'Compra no encontrada.');
        }

        return redirect()->to('/compra');
    }
}
