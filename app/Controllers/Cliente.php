<?php 

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ciudadModel;
use App\Models\ClienteModel;

class Cliente extends BaseController

{
    protected $ciudadModel;
    protected $Cliente;

    public function __construct()
    {
        $this->ciudadModel = new ciudadModel();
        $this->Cliente = new ClienteModel();
    }

    public function verificarRut()
{
    // Recuperamos el RUT del parámetro GET
    $rut = $this->request->getGet('rut');
    
    // Comprobamos si el RUT existe en la base de datos
    $existingRut = $this->Cliente->where('cli_rut', $rut)->first();
    
    if ($existingRut) {
        return $this->response->setJSON(['exists' => true]);
    } else {
        return $this->response->setJSON(['exists' => false]);
    }
}


    private function traducirEstado($cli_estado)
{
    $estado = [
        1 => 'Activo',
        2 => 'Inactivo',

    ];
    return $estado[$cli_estado] ?? 'Desconocido';
}

    public function index()
    {
        $cliente = $this->Cliente->select('*')
        ->join('ciudad as c', 'c.id_ciudad = CIUDAD_id_ciudad')
        ->findAll();

        foreach ($cliente as &$cli) {
            $cli['cli_estado'] = $this->traducirEstado($cli['cli_estado']);
        }

        $data = ['titulo' => 'Cliente', 'datosmodificarcliente' => $cliente];

        echo view('header');
        echo view('cliente/modificarcliente', $data);
        echo view('footer');

        }

    public function nuevocliente()
    {

        $data['ciudades'] = $this->ciudadModel->findAll();

        echo view('header');
        echo view('cliente/nuevocliente', $data);
        echo view('footer');
    }

    public function insertar()
    {
        $this-> Cliente->save(
            ['cli_rut'=> $this->request->getPost('cli_rut'),
            'cli_nombre'=> $this->request->getPost('cli_nombre'),
            'cli_apellido'=> $this->request->getPost('cli_apellido'),
            'cli_direccion'=> $this->request->getPost('cli_direccion'),
            'cli_telefono'=> $this->request->getPost('cli_telefono'),
            'cli_estado'=> $this->request->getPost('cli_estado'),
            'cli_numero'=> $this->request->getPost('cli_numero'),
            'CIUDAD_id_ciudad'=> $this->request->getPost('CIUDAD_id_ciudad')]);

            return redirect()->to(base_url('modificarcliente'));
    }

    public function editar($id_cliente)
{
    $Cliente = $this->Cliente->where('id_cliente', $id_cliente)->first();

    $data = [
        'clienteeditar' => $Cliente,
        'ciudad' => $this->ciudadModel->where('id_ciudad', $Cliente['CIUDAD_id_ciudad'])->first(),
        'ciudades' => $this->ciudadModel->findAll()
    ];

    echo view('header');
    echo view('cliente/editarcliente', $data);
    echo view('footer');
}
public function actualizar()
{

    $id_cliente = $this->request->getPost('id_cliente');
    
    $datos_actualizados = [
        'cli_rut' => $this->request->getPost('cli_rut'),
        'cli_nombre' => $this->request->getPost('cli_nombre'),
        'cli_apellido' => $this->request->getPost('cli_apellido'),
        'cli_direccion' => $this->request->getPost('cli_direccion'),
        'cli_telefono' => $this->request->getPost('cli_telefono'),
        'cli_estado' => $this->request->getPost('cli_estado'),
        'cli_numero' => $this->request->getPost('cli_numero'),
        'CIUDAD_id_ciudad' => $this->request->getPost('CIUDAD_id_ciudad')
    ];

    $clienteModel = new \App\Models\ClienteModel();

    // Usar el método where explícitamente para la actualización
    $clienteModel->where('id_cliente', $id_cliente);
    
    if ($clienteModel->update($id_cliente, $datos_actualizados)) {
        return redirect()->to(base_url('cliente/modificarcliente'));
        
    }
}

public function eliminar($id_cliente)
{
    // Eliminar el registro
    $this->Cliente->delete($id_cliente);

    return redirect()->to(base_url('cliente/modificarcliente'));
}




}