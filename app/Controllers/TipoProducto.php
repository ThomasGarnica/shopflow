<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TipoProductoModel;
use app\models\ProductoModel;

class TipoProducto extends BaseController
{
    protected $tipoproducto;
    protected $producto;

    public function __construct()
    {
        $this->tipoproducto = new TipoProductoModel();
    }

    public function index()
{
    $tipoproducto = $this->tipoproducto->findAll();
    
    $data = ['modificartipoproducto' => $tipoproducto];

    echo view('header');
    echo view('tipoproducto/modificartipoproducto', $data);
    echo view('footer');
}

    public function nuevotipoproducto()
    {
        echo view('header');
        echo view('tipoproducto/nuevotipoproducto');
        echo view('footer');
    }

    public function insertar()
    {
        $this-> tipoproducto->save(
            ['tip_nombre'=> $this->request->getPost('tip_nombre')]);

            return redirect()->to(base_url('tipoproducto/modificartipoproducto'));
    }

    public function editar($id_tipo_producto)
    {
        $tipoproducto = $this->tipoproducto->find($id_tipo_producto);

        $data = [
            'modificartipoproducto' => $tipoproducto
        ];

        echo view('header');
        echo view('tipoproducto/editartipoproducto', $data);
        echo view('footer');
    }

    public function actualizar()
    {
        $tipoproducto = $this->tipoproducto->find($this->request->getPost('id_tipo_producto'));
    
        $this->tipoproducto->update($this->request->getPost('id_tipo_producto'), 
            [
                'tip_nombre' => $this->request->getPost('tip_nombre')
            ]);

        return redirect()->to(base_url('tipoproducto/modificartipoproducto'));
    }
    
    public function eliminar($id_tipo_producto)
    {
        // Eliminar el tipo de producto
        if ($this->tipoproducto->delete($id_tipo_producto)) {
            // Redirigir después de la eliminación
            return redirect()->to(base_url('tipoproducto/modificartipoproducto'));
        } else {
            // Si no se puede eliminar, puedes agregar un mensaje de error
            return redirect()->back()->with('error', 'No se pudo eliminar el tipo de producto.');
        }
    }
    
}    
