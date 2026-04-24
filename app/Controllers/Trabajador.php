<?php 

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TrabajadorModel;
use App\Models\ciudadModel;

class Trabajador extends BaseController

{
    protected $trabajador;
    protected $ciudadModel;

    public function __construct()
    {
        $this->trabajador = new TrabajadorModel();
        $this->ciudadModel = new ciudadModel();
    }

    public function verificarRut()
    {
        // Recuperamos el RUT del parámetro GET
        $rut = $this->request->getGet('rut');
        
        // Comprobamos si el RUT existe en la base de datos
        $existingRut = $this->trabajador->where('tra_rut', $rut)->first();
        
        if ($existingRut) {
            return $this->response->setJSON(['exists' => true]);
        } else {
            return $this->response->setJSON(['exists' => false]);
        }
    }
    private function traducirCargo($tra_cargo)
{
    $cargos = [
        1 => 'Administrador',
        2 => 'Vendedor',
        3 => 'Reponedor'
    ];

    return $cargos[$tra_cargo] ?? 'Desconocido';
}
    public function index()
    {

        $trabajador = $this->trabajador->select('*')
        ->join('ciudad as c', 'c.id_ciudad = CIUDAD_id_ciudad')
        ->findAll();

        foreach ($trabajador as &$t) {
            $t['tra_cargo'] = $this->traducirCargo($t['tra_cargo']);
        }

        $data = ['titulo' => 'Trabajador', 'datosmodificar' => $trabajador];

        echo view('header');
        echo view('trabajador/modificartrabajador', $data);
        echo view('footer');

        }

        public function nuevo()
{
    $ciudades = $this->ciudadModel->findAll();
    $data['ciudades'] = $this->ciudadModel->findAll();
echo view('header');
echo view('trabajador/nuevo', $data);
echo view('footer');

}

    public function insertar()
{
    $errorMessage = ''; // Variable para el mensaje de error

    try {
        // Verificar si el RUT ya existe en la base de datos
        $existingRut = $this->trabajador->where('tra_rut', $this->request->getPost('tra_rut'))->first();

        if ($existingRut) {
            // Si el RUT ya existe, asignamos el mensaje de error
            $errorMessage = "El RUT ingresado ya existe. La página está congelada.";
            throw new \Exception($errorMessage);
        }


        // Si el RUT no existe, continuamos con la inserción
        $this->trabajador->save([
            'tra_rut' => $this->request->getPost('tra_rut'),
            'tra_nombre' => $this->request->getPost('tra_nombre'),
            'tra_apellido' => $this->request->getPost('tra_apellido'),
            'tra_direccion' => $this->request->getPost('tra_direccion'),
            'tra_telefono' => $this->request->getPost('tra_telefono'),
            'tra_fecha_nacimiento' => $this->request->getPost('tra_fecha_nacimiento'),
            'tra_cargo' => $this->request->getPost('tra_cargo'),
            'tra_correo' => $this->request->getPost('tra_correo'),
            'CIUDAD_id_ciudad' => $this->request->getPost('CIUDAD_id_ciudad')
        ]);

        // Si todo fue bien, asignamos un mensaje de éxito
        $errorMessage = "El trabajador se ha insertado correctamente.";

    } catch (\Exception $e) {
        // En caso de error, asignamos el mensaje de error
        $errorMessage = $e->getMessage();
    }

    $ciudades = $this->ciudadModel->findAll();
    // Pasamos el mensaje de error (o éxito) a la vista
    return view('header') .
        view('trabajador/nuevo', [
                'errorMessage' => $errorMessage,
                'ciudades' => $ciudades
        ]) .
        view('footer');
}


    public function editar($id_trabajador)
{
    $trabajador = $this->trabajador->where('id_trabajador', $id_trabajador)->first();

    $cargos = [
        1 => 'Administrador',
        2 => 'Vendedor',
        3 => 'Reponedor'
    ];
    $cargo = isset($cargos[$trabajador['tra_cargo']]) ? $cargos[$trabajador['tra_cargo']] : '';

    $data = [
        'trabajadoreditar' => $trabajador,
        'ciudad' => $this->ciudadModel->where('id_ciudad', $trabajador['CIUDAD_id_ciudad'])->first(),
        'cargo' => $cargo,
        'ciudades' => $this->ciudadModel->findAll(),
        'fecha_nacimiento' => $trabajador['tra_fecha_nacimiento']
    ];

    echo view('header');
    echo view('trabajador/editartrabajador', $data);
    echo view('footer');
}


public function actualizar()
{
    try {
        // Obtener los datos del trabajador actual
        $trabajador = $this->trabajador->find($this->request->getPost('id_trabajador'));

        // Actualizar el trabajador sin modificar el correo
        $this->trabajador->update($this->request->getPost('id_trabajador'), [
            'tra_rut' => $this->request->getPost('tra_rut'),
            'tra_nombre' => $this->request->getPost('tra_nombre'),
            'tra_apellido' => $this->request->getPost('tra_apellido'),
            'tra_direccion' => $this->request->getPost('tra_direccion'),
            'tra_telefono' => $this->request->getPost('tra_telefono'),
            'tra_fecha_nacimiento' => $this->request->getPost('tra_fecha_nacimiento'),
            'tra_cargo' => $this->request->getPost('tra_cargo'),
            // No se incluye 'tra_correo' ya que no se puede modificar
            'CIUDAD_id_ciudad' => $this->request->getPost('CIUDAD_id_ciudad')
        ]);
        
        return redirect()->to(base_url('trabajador/modificartrabajador'));

    } catch (\Exception $e) {
        // Si hay un error, captura la excepción y muestra un mensaje de error
        echo "Ocurrió un error al actualizar el trabajador. La página está congelada.";
        exit(); // Detenemos la ejecución
    }
}


public function eliminar($id_trabajador)
{
    // Eliminar las referencias en la tabla 'usuario' donde 'TRABAJADOR_id_trabajador' es igual al id del trabajador
    $db = \Config\Database::connect();
    $builder = $db->table('usuario');
    
    // Eliminar las filas de la tabla 'usuario' que hacen referencia al trabajador
    $builder->where('TRABAJADOR_id_trabajador', $id_trabajador);
    $builder->delete();
    
    // Luego eliminar el trabajador de la tabla 'trabajador'
    $this->trabajador->delete($id_trabajador);
    
    // Redirigir de vuelta con un mensaje de éxito
    return redirect()->to(base_url('trabajador/modificartrabajador'))->with('success', 'Trabajador eliminado correctamente');
}
}