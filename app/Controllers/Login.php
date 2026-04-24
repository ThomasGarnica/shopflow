<?php

    namespace App\Controllers;
    
    use App\Models\UsuarioModel;
    use CodeIgniter\Controller;
    
    class Login extends Controller
    {
        protected $model;
    
        public function __construct()
        {
            // Cargar el modelo de usuario
            $this->model = new UsuarioModel();
        }
    
        // Mostrar el formulario de login
        public function index()
        {
            // Si el usuario ya está logueado, redirigir a la página de bienvenida
            if (session()->has('user')) {
                return redirect()->to('/bienvenida');
            }
    
            // Si no está logueado, mostrar el formulario de login
            return view('login');
        }
    
        // Método de validación de login
        public function validar()
{
    // Recuperar el nombre de usuario y la contraseña desde el formulario
    $usuario = $this->request->getPost('usu_nombre');
    $password = $this->request->getPost('usu_password');

    // Buscar al usuario en la base de datos por el nombre de usuario
    $user = $this->model->where('usu_nombre', $usuario)->first();

    // Verificar si el usuario existe
    if (!$user) {
        // Si el usuario no existe, mostrar mensaje de error y redirigir
        session()->setFlashdata('error', 'Usuario incorrecto');
        return redirect()->to('/login');
    }

    // Si el usuario existe, comparamos la contraseña ingresada con el hash almacenado
    if (password_verify($password, $user['usu_password'])) {
        // Si la contraseña es correcta, guardar los datos del usuario en la sesión
        session()->set('user', $user);
        session()->set('is_logged_in', true); // Agregar esta línea

        return redirect()->to('/bienvenida');
    } else {
        // Si la contraseña es incorrecta, mostrar un mensaje de error
        session()->setFlashdata('error', 'Contraseña incorrecta');
        return redirect()->to('/login');
    }
}

    }



