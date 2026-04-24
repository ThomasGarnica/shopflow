<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Logout extends Controller
{
    public function logout()
    {
        // Destruir todos los datos de la sesión
        session()->destroy();

        // Redirigir al usuario a la página de login
        return redirect()->to('/login');
    }
}
