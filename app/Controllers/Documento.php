<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use app\Models\DocumentoModel;

class Documento extends BaseController
{
    protected $documento;
        public function __construct()
    {
        $this->documento = new \App\Models\DocumentoModel();
    }

    public function index()
{
    $documento = $this->documento->findAll();
    
    $data = ['datosdocumento' => $documento];

    echo view('header');
    echo view('documento/modificardocumento', $data);
    echo view('footer');
}

public function nuevodocumento()
{

    echo view('header');
    echo view('documento/nuevodocumento'); 
    echo view('footer');
}

    public function insertar()
    {
        $this-> documento->save(
            ['doc_fecha'=> $this->request->getPost('doc_fecha'),
            'DOCUMENTO_EGRESO_id_doc_egreso'=> $this->request->getPost('DOCUMENTO_EGRESO_id_doc_egreso'),
            'DOCUMENTO_INGRESO_id_doc_ingreso'=> $this->request->getPost('DOCUMENTO_INGRESO_id_doc_ingreso')
        ]);

            return redirect()->to(base_url('documento/modificardocumento'));
    }

    public function editar($id_documento)
    {
        $documento = $this->documento->find($id_documento);
    
        $data = [
            'datosdocumento' => $documento
        ];
    
        echo view('header');
        echo view('documento/editardocumento', $data);
        echo view('footer');
    }
    

    public function actualizar()
{
    $id_documento = $this->request->getPost('id_documento');
    
    // Verificar si el documento existe
    $documento = $this->documento->find($id_documento);
    
    if ($documento) {
        $data = [
            'doc_fecha' => $this->request->getPost('doc_fecha'),
            'DOCUMENTO_EGRESO_id_doc_egreso' => $this->request->getPost('DOCUMENTO_EGRESO_id_doc_egreso'),
            'DOCUMENTO_INGRESO_id_doc_ingreso' => $this->request->getPost('DOCUMENTO_INGRESO_id_doc_ingreso')
        ];

        // Verificar si se subieron nuevos archivos
        if ($this->request->getFile('DOCUMENTO_EGRESO_id_doc_egreso')->isValid()) {
            $fileEgreso = $this->request->getFile('DOCUMENTO_EGRESO_id_doc_egreso');
            $newNameEgreso = $fileEgreso->getRandomName();  // Cambiar el nombre del archivo para evitar conflictos
            $fileEgreso->move(WRITEPATH . 'uploads/egreso', $newNameEgreso);
            $data['DOCUMENTO_EGRESO_id_doc_egreso'] = $newNameEgreso;  // Actualizar el nombre del archivo
        }

        if ($this->request->getFile('DOCUMENTO_INGRESO_id_doc_ingreso')->isValid()) {
            $fileIngreso = $this->request->getFile('DOCUMENTO_INGRESO_id_doc_ingreso');
            $newNameIngreso = $fileIngreso->getRandomName();
            $fileIngreso->move(WRITEPATH . 'uploads/ingreso', $newNameIngreso);
            $data['DOCUMENTO_INGRESO_id_doc_ingreso'] = $newNameIngreso;
        }

        // Usar explícitamente el método 'where' para actualizar
        $this->documento->where('id_documento', $id_documento)->set($data)->update();

    } else {
        // Si no se encuentra el documento, redirigir con un mensaje de error
        return redirect()->to(base_url('documento/modificardocumento'));
    }

    // Redirigir después de la actualización
    return redirect()->to(base_url('documento/modificardocumento'));
}


    public function eliminar($id_documento)
    {
        // Buscar el tipo de pago en la base de datos por ID
        $documento = $this->documento->find($id_documento);
    
        // Verificar si el tipo de pago existe
        if ($documento) {
            // Eliminar el tipo de pago de la base de datos
            $this->documento->delete($id_documento);
            
            // Redirigir con mensaje de éxito
            return redirect()->to(base_url('documento/modificardocumento'));
        } else {
            // Si no se encuentra el tipo de pago, redirigir con mensaje de error
            return redirect()->to(base_url('documento/modificardocumento'));
        }
    }
    

}