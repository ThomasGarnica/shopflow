<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BodegaModel;
use App\Models\ProductoModel;

class Bodega extends BaseController
{
    protected $bodega;
    protected $producto;
    public function __construct()
    {
        $this->bodega = new BodegaModel();
        $this->producto = new ProductoModel();
    }

    public function index()
{
    $bodega = $this->bodega->findAll();
    
    $data = ['modificarbodega' => $bodega];
    $db = \Config\Database::connect();
    $builder = $db->table('bodega');
    $data['bodega'] = $builder->get()->getResultArray();

    echo view('header');
    echo view('bodega/modificarbodega', $data);
    echo view('footer');
}

    public function nuevabodega()
    {
        echo view('header');
        echo view('bodega/nuevabodega');
        echo view('footer');
    }

    public function insertar()
    {
        $this-> bodega->save(
            ['bod_nombre'=> $this->request->getPost('bod_nombre'),
            'bod_capacidad'=> $this->request->getPost('bod_capacidad'),
            'bod_ubicacion'=> $this->request->getPost('bod_ubicacion')]);

            return redirect()->to(base_url('bodega/modificarbodega'));
    }

    public function editar($id_bodega)
    {
        $bodega = $this->bodega->find($id_bodega);

        $data = [
            'bodegaeditar' => $bodega
        ];

        echo view('header');
        echo view('bodega/editarbodega', $data);
        echo view('footer');
    }

    public function actualizar()
    {
        $bodega = $this->bodega->find($this->request->getPost('id_bodega'));
    
        $this->bodega->update($this->request->getPost('id_bodega'), 
            [
                'bod_nombre' => $this->request->getPost('bod_nombre'),
                'bod_capacidad' => $this->request->getPost('bod_capacidad'),
                'bod_ubicacion' => $this->request->getPost('bod_ubicacion')
            ]);

        return redirect()->to(base_url('bodega/modificarbodega'));
    }
    

    public function eliminar($id_bodega)
{
    $db = \Config\Database::connect();
    $builderBodega = $db->table('bodega');
    $builderProducto = $db->table('producto');
    
    // Verificar si la bodega existe
    if (!$builderBodega->where('id_bodega', $id_bodega)->countAllResults()) {
        return redirect()->to(base_url('bodega'))->with('error', 'Bodega no encontrada.');
    }

    // Eliminar los productos asociados a esta bodega
    // Opción 1: Eliminar todos los productos relacionados con esta bodega
    $builderProducto->where('BODEGA_id_bodega', $id_bodega)->delete();

    // Opción 2: Establecer los productos a NULL en el campo BODEGA_id_bodega
    // $builderProducto->where('BODEGA_id_bodega', $id_bodega)->update(['BODEGA_id_bodega' => NULL]);

    // Ahora eliminar la bodega
    $builderBodega->delete(['id_bodega' => $id_bodega]);

    // Redirigir con mensaje de éxito
    return redirect()->to(base_url('bodega'))->with('success', 'Bodega eliminada correctamente.');
}


public function verBodega($id_bodega)
    {
        // Crear una instancia del modelo
        $bodegaModel = new BodegaModel();

        // Obtener la información de la bodega desde la base de datos
        $bodega = $bodegaModel->find($id_bodega);

        // Verificar si la bodega existe
        if ($bodega) {
            // Pasar los datos de la bodega a la vista
            return view('bodega/detalles', ['bodega' => $bodega]);
        } else {
            // Si no se encuentra la bodega, redirigir con un mensaje de error
            session()->setFlashdata('error', 'Bodega no encontrada');
            return redirect()->to('/bodega/listar');
        }
    
}
}