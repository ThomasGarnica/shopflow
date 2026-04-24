<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;
use App\Models\TrabajadorModel;

class Usuario extends BaseController
{
    protected $usuario;
    protected $trabajador;

    public function __construct()
    {
        $this->usuario = new UsuarioModel();
        $this->trabajador = new TrabajadorModel();
    }

    public function index()
{
    $usuario = $this->usuario
    
    ->select('usuario.*, CONCAT(tra_nombre, " ", tra_apellido) as nombre_completo')

    ->join('trabajador', 'trabajador.id_trabajador = usuario.TRABAJADOR_id_trabajador') 
    ->findAll();

    
    // Pasar los datos a la vista
    $data = [
        'datosusuario' => $usuario,
    ];

    // Cargar las vistas
    echo view('header');
    echo view('usuario/modificarusuario', $data);
    echo view('footer');
}


    public function nuevousuario()
    {
        $trabajadores = $this->trabajador->select('id_trabajador, tra_nombre, tra_apellido')->findAll();
        $usuarios = $this->usuario->findAll();

        $data = [
            'datosusuario' => $usuarios,
            'trabajadores' => $trabajadores,
        ];

        echo view('header');
        echo view('usuario/nuevousuario', $data);
        echo view('footer');
    }

    public function insertar()
    {
        // Recupera los datos del formulario
        $nombre = $this->request->getPost('usu_nombre');
        $password = $this->request->getPost('usu_password');
        $trabajador = $this->request->getPost('TRABAJADOR_id_trabajador');

        // Hashea la contraseña antes de almacenarla
        $hash = password_hash($this->request->getPost('usu_password'), PASSWORD_DEFAULT);

// Almacenar el hash en la base de datos
$this->usuario->save([
    'usu_nombre' => $this->request->getPost('usu_nombre'),
    'usu_password' => $hash, // Guardamos el hash, no la contraseña en texto plano
    'TRABAJADOR_id_trabajador' => $trabajador
]);

        return redirect()->to(base_url('usuario/modificarusuario'));
    }

    public function editar($id_usuario)
    {
        $usuario = $this->usuario->where('id_usuario', $id_usuario)->first();
        $data = ['datos' => $usuario];

        echo view('header');
        echo view('usuario/editarusuario', $data);
        echo view('footer');
    }

    public function actualizar()
    {
        $id_usuario = $this->request->getPost('id_usuario');
        $nombre = $this->request->getPost('usu_nombre');
        $password = $this->request->getPost('usu_password');
        $repitePassword = $this->request->getPost('repite_password');

        // Si la contraseña no está vacía, hashearla antes de actualizarla
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
        } else {
            // Si la contraseña está vacía, no modificarla
            $hash = $this->usuario->where('id_usuario', $id_usuario)->first()['usu_password'];
        }

        // Actualizar el usuario
        $this->usuario->update($id_usuario, [
            'usu_nombre' => $nombre,
            'usu_password' => $hash,
        ]);

        return redirect()->to(base_url('usuario/modificarusuario'));
    }

    public function eliminar($id_usuario)
    {
        // Eliminar el usuario
        $this->usuario->delete($id_usuario);

        return redirect()->to(base_url('usuario/modificarusuario'));
    }
}

