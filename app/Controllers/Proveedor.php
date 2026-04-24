<?php 

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ciudadModel;
use App\Models\ProveedorModel;


class Proveedor extends BaseController
{
    protected $ciudad;
    protected $proveedor;

    public function __construct()
    {
        $this->ciudad = new ciudadModel();
        $this->proveedor =  new ProveedorModel();

    }

    public function verificarRut()
{
    // Recuperamos el RUT del parámetro GET
    $rut = $this->request->getGet('rut');
    
    // Comprobamos si el RUT existe en la base de datos
    $existingRut = $this->proveedor->where('pro_rut', $rut)->first();
    
    if ($existingRut) {
        return $this->response->setJSON(['exists' => true]);
    } else {
        return $this->response->setJSON(['exists' => false]);
    }
}


    public function index()
    {

        $ciudad = $this->ciudad->findAll(); 
        $proveedor = $this->proveedor->findAll();

        $proveedor = $this->proveedor->select('*')
        ->join('ciudad as c', 'c.id_ciudad = CIUDAD_id_ciudad')
        ->findAll();

        $data = [

            'datosproveedor' => $proveedor,
            'ciudad'=> $ciudad
        ];
        
        $db = \Config\Database::connect();
        $builder = $db->table('proveedor');
        $data['proveedor'] = $builder->get()->getResultArray();

        echo view('header');
        echo view('proveedor/modificarproveedor', $data);
        echo view('footer');
    }

    public function nuevoproveedor()
    {
        $data['proveedor'] = $this->proveedor->findAll();
        $data['ciudad'] = $this->ciudad->findAll();
        

        echo view('header');
        echo view('proveedor/nuevoproveedor', $data);
        echo view('footer');
    }

    public function insertar()
    {
        $this-> proveedor->save(
            ['pro_rut'=> $this->request->getPost('pro_rut'),
            'pro_nombre'=> $this->request->getPost('pro_nombre'),
            'pro_apellido'=> $this->request->getPost('pro_apellido'),
            'pro_direccion'=> $this->request->getPost('pro_direccion'),
            'pro_telefono'=> $this->request->getPost('pro_telefono'),
            'pro_email'=> $this->request->getPost('pro_email'),
            'pro_giro'=> $this->request->getPost('pro_giro'),
            'CIUDAD_id_ciudad'=> $this->request->getPost('CIUDAD_id_ciudad')]);

            return redirect()->to(base_url('proveedor'));
    }

    public function editar($id_proveedor)
    {
        $ciudad = $this->ciudad->findAll(); 
        $proveedor = $this->proveedor->findAll();
        $proveedor = $this->proveedor->where('id_proveedor', $id_proveedor)->first();
    
        $data = [
            'editarproveedor' => $proveedor,
            'ciudad' => $this->ciudad->findAll(),  // Obtienes todas las ciudades
        ];

        echo view('header');
        echo view('proveedor/editarproveedor', $data);
        echo view('footer');
    }

    public function actualizar()
{
    // Recuperamos los datos del formulario
    $idProveedor = $this->request->getPost('id_proveedor');
    $rut = $this->request->getPost('pro_rut');

    // Comprobamos si el RUT ya existe en la base de datos, pero ignoramos el RUT del proveedor actual
    $existingRut = $this->proveedor
        ->where('pro_rut', $rut)
        ->where('id_proveedor !=', $idProveedor) // Aseguramos que no estamos comparando el mismo proveedor
        ->first();

    if ($existingRut) {
        // Si el RUT ya existe, redirigimos al formulario con un mensaje de error
        return redirect()->to('/proveedor/editar/' . $idProveedor);
    }

    // Procedemos con la actualización del proveedor si el RUT no es duplicado
    $data = [
        'pro_rut' => $rut,
        'pro_nombre' => $this->request->getPost('pro_nombre'),
        'pro_apellido' => $this->request->getPost('pro_apellido'),
        'pro_direccion' => $this->request->getPost('pro_direccion'),
        'pro_telefono' => $this->request->getPost('pro_telefono'),
        'pro_email' => $this->request->getPost('pro_email'),
        'pro_giro' => $this->request->getPost('pro_giro'),
        'CIUDAD_id_ciudad' => $this->request->getPost('CIUDAD_id_ciudad')
    ];

    // Actualizamos el proveedor
    $this->proveedor->update($idProveedor, $data);

    // Redirigimos con un mensaje de éxito
    session()->setFlashdata('success', 'Proveedor actualizado correctamente.');
    return redirect()->to('proveedor/' . $idProveedor);
}



    public function eliminar($id_proveedor)
    {
        // Cargar la base de datos
        $db = \Config\Database::connect();
        $builder = $db->table('proveedor');

        // Eliminar el producto por su id
        $builder->delete(['id_proveedor' => $id_proveedor]);

        // Redirigir de vuelta a la lista de productos
        return redirect()->to(base_url('proveedor'))->with('success', 'Proveedor eliminado correctamente.');
    }
}