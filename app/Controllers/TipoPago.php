<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use app\Models\TipoPagoModel;

class TipoPago extends BaseController
{
    protected $tipopago;
        public function __construct()
    {
        $this->tipopago = new \App\Models\TipoPagoModel();
    }

    public function index()
{
    $tipopago = $this->tipopago->findAll();
    
    $data = ['datostipopago' => $tipopago];

    echo view('header');
    echo view('tipopago/modificartipopago', $data);
    echo view('footer');
}

public function nuevotipopago()
{

    echo view('header');
    echo view('tipopago/nuevotipopago'); 
    echo view('footer');
}

    public function insertar()
    {
        $this-> tipopago->save(
            ['ti_pag_nombre'=> $this->request->getPost('ti_pag_nombre')]);

            return redirect()->to(base_url('tipopago/modificartipopago'));
    }

    public function editar($id_tipo_pago)
    {
        $tipopago = $this->tipopago->find($id_tipo_pago);
    
        $data = [
            'editartipopago' => $tipopago
        ];
    
        echo view('header');
        echo view('tipopago/editartipopago', $data);
        echo view('footer');
    }
    

    public function actualizar()
    {
        $id_tipo_pago = $this->request->getPost('id_tipo_pago');
    
        // Encontrar el tipo de pago por ID
        $tipopago = $this->tipopago->find($id_tipo_pago);
        
        // Si se encuentra el tipo de pago, proceder con la actualización
        if ($tipopago) {
            // Actualizar el tipo de pago con el nuevo nombre
            $this->tipopago->update($id_tipo_pago, [
                'ti_pag_nombre' => $this->request->getPost('ti_pag_nombre')
            ]);
        }
        
        // Redirigir al listado de tipos de pago
        return redirect()->to(base_url('tipopago/modificartipopago'));
    }
    

    public function eliminar($id_tipo_pago)
    {
        // Buscar el tipo de pago en la base de datos por ID
        $tipopago = $this->tipopago->find($id_tipo_pago);
    
        // Verificar si el tipo de pago existe
        if ($tipopago) {
            // Eliminar el tipo de pago de la base de datos
            $this->tipopago->delete($id_tipo_pago);
            
            // Redirigir con mensaje de éxito
            return redirect()->to(base_url('tipopago/modificartipopago'))->with('success', 'Tipo de pago eliminado con éxito.');
        } else {
            // Si no se encuentra el tipo de pago, redirigir con mensaje de error
            return redirect()->to(base_url('tipopago/modificartipopago'))->with('error', 'Tipo de pago no encontrado.');
        }
    }
    

}