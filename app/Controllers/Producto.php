<?php 

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductoModel;
use App\Models\TipoProductoModel;
use App\Models\BodegaModel;

class Producto extends BaseController
{
    protected $producto;
    protected $tipoproducto;
    protected $bodega;

    public function __construct()
    {
        $this->producto = new ProductoModel();
        $this->tipoproducto = new TipoProductoModel();
        $this->bodega = new BodegaModel();
    }

    public function obtenerBodega($bodegaId) {
        $bodega = $this->bodega->find($bodegaId);
        return $this->response->setJSON($bodega);
    }

    public function obtenerProductosEnBodega($bodegaId) {
        $db = \Config\Database::connect();
        $builder = $db->table('producto');
        $builder->selectSum('pro_cantidad');
        $builder->where('BODEGA_id_bodega', $bodegaId);
        $query = $builder->get();
        $productos_en_bodega = $query->getRow();
        return $this->response->setJSON(['sumProCantidad' => $productos_en_bodega->pro_cantidad ?? 0]);
    }
    public function index()
{
    // Realizamos la consulta para obtener los productos con el nombre del tipo de producto y bodega
    $producto = $this->producto->select('producto.*, tp.tip_nombre as tipo_producto, b.bod_nombre as bodega')  // Seleccionamos todos los campos de producto y los nombres
        ->join('tipo_producto as tp', 'tp.id_tipo_producto = producto.TIPO_PRODUCTO_id_tipo_producto')  // Join con tipo_producto
        ->join('bodega as b', 'b.id_bodega = producto.BODEGA_id_bodega')  // Join con bodega
        ->findAll();

    $bodega = $this->bodega->findAll();

    $data = [
        'datosproducto' => $producto,
        'datosbodega' => $bodega
    ];

    echo view('header');
    echo view('productos/producto', $data);
    echo view('footer');
}
    public function nuevoproducto()
    {
        $data['producto'] = $this->tipoproducto->findAll();
        $data['bodega'] = $this->bodega->findAll();
        $data['bodega'] = $this->bodega->getBodegas(); 

        echo view('header');
        echo view('productos/nuevoproducto', $data);
        echo view('footer');
    }

    
    public function insertar()
{

    $pro_cantidad = $this->request->getPost('pro_cantidad');
    $pro_stock = $pro_cantidad;
    $pro_total = $pro_stock;

    // Guardamos el nuevo producto
    $data = [
        'pro_nombre' => $this->request->getPost('pro_nombre'),
        'pro_precio' => $this->request->getPost('pro_precio'),
        'pro_cantidad' => $pro_cantidad, // Guardamos la cantidad
        'pro_stock' => $pro_stock,       // Inicializamos el stock con la cantidad
        'pro_descripcion' => $this->request->getPost('pro_descripcion'),
        'TIPO_PRODUCTO_id_tipo_producto' => $this->request->getPost('TIPO_PRODUCTO_id_tipo_producto'),
        'BODEGA_id_bodega' => $this->request->getPost('BODEGA_id_bodega')
    ];

    $this->producto->save($data);

        $productos = $this->producto->select('pro_nombre, pro_precio, pro_cantidad, pro_stock, pro_descripcion, tp.tip_nombre')
    ->join('tipo_producto as tp', 'tp.id_tipo_producto = producto.TIPO_PRODUCTO_id_tipo_producto')
    ->join('bodega as b', 'b.id_bodega = producto.BODEGA_id_bodega') 
    ->findAll();

        return redirect()->to(base_url('producto'));
    }

    public function editar($id_producto)
    {
        $productoModel = new ProductoModel();
        $tipoProductoModel = new TipoProductoModel();
        $bodegaModel = new BodegaModel();


        $producto = $productoModel->find($id_producto);
        
        if (!$producto) {

            return redirect()->to('/producto'); 
        }

        $categoria = $tipoProductoModel->find($producto['TIPO_PRODUCTO_id_tipo_producto']);
        
        if ($categoria) {
            $producto['tip_nombre'] = $categoria['tip_nombre'];  
        } else {
            $producto['tip_nombre'] = 'Categoría no encontrada';  
        }
        
        $data['tiposProducto'] = $tipoProductoModel->findAll();
        $data['bodega'] = $bodegaModel->findAll();

        $data['productoeditar'] = $producto;

        echo view('header');
        echo view('productos/editarproducto', $data);
        echo view('footer');
    }

    public function actualizar()
{
    // Obtenemos los datos del formulario
    $id_producto = $this->request->getPost('id_producto');
    $pro_cantidad = $this->request->getPost('pro_cantidad');
    
    // Obtenemos el producto actual de la base de datos
    $producto = $this->producto->find($id_producto);

    // Si no se encuentra el producto, redirigimos
    if (!$producto) {
        return redirect()->to('/producto');
    }

    // Calculamos el nuevo stock sumando la cantidad ingresada al stock actual
    $nuevoStock = $producto['pro_stock'] + $pro_cantidad;

    // El pro_total es igual al pro_stock, ya que refleja la cantidad total
    $pro_total = $nuevoStock;

    // Datos a actualizar
    $data = [
        'pro_precio' => $this->request->getPost('pro_precio'),
        'pro_cantidad' => $pro_cantidad,  // Se actualiza la cantidad
        'pro_stock' => $nuevoStock,       // Se actualiza el stock sumando la cantidad ingresada
        'pro_total' => $pro_total,        // El total es igual al stock
        'pro_descripcion' => $this->request->getPost('pro_descripcion'),
        'BODEGA_id_bodega' => $this->request->getPost('BODEGA_id_bodega')
    ];

    // Actualizamos el producto con los nuevos datos
    $this->producto->update($id_producto, $data);

    // Redirigimos a la lista de productos
    return redirect()->to('/producto');
}


    public function eliminar($id_producto)
    {

        $producto = $this->producto->find($id_producto);
        if ($producto) {
            $this->producto->delete($id_producto);
            session()->setFlashdata('success', 'Producto eliminado correctamente');
        } else {
            session()->setFlashdata('error', 'Producto no encontrado');
        }
        return redirect()->to('/producto');
    }

    public function verproducto($id_producto)
    {

        $producto = $this->producto->find($id_producto);
        
        if (!$producto) {
            return $this->response->setJSON(['error' => 'Producto no encontrado']);
        }
        
        return $this->response->setJSON($producto);
    }
}





