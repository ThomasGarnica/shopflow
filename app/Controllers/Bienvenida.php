<?php

namespace App\Controllers;

class Bienvenida extends BaseController
{

    public function __construct()
    {
        
    }

    public function index()
    {
        // Esta página estará protegida por la verificación de autenticación
        echo view('header');
        echo view('bienvenida');
        echo view('footer');
    }

}

