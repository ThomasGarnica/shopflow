<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('');
$routes->setDefaultMethod('');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

// Rutas públicas
$routes->get('/', 'Usuario::login');
$routes->get('/login', 'Login::index');  
$routes->post('/login/validar', 'Login::validar');  

// Rutas protegidas por el filtro auth
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Rutas para Producto
    $routes->get('producto', 'Producto::index');
    $routes->get('producto/nuevoproducto/(:num)', 'Producto::nuevoproducto/$1');
    $routes->get('productos/editarproducto/(:num)', 'Producto::editar/$1');
    $routes->post('producto/insertar', 'Producto::insertar');
    $routes->post('producto/actualizar', 'Producto::actualizar');
    $routes->get('productos/producto','Producto::index');
    $routes->get('productos/eliminar/(:num)', 'Producto::eliminar/$1');
    $routes->get('productos/verproducto/(:num)', 'Producto::verproducto/$1');

    // Rutas para Trabajadores
    $routes->get('modificartrabajador','Trabajador::index');
    $routes->get('trabajador/editartrabajador/(:num)', 'Trabajador::editar/$1');
    $routes->post('trabajador/insertar', 'Trabajador::insertar');
    $routes->get('trabajador/eliminar/(:num)', 'Trabajador::eliminar/$1');
    $routes->post('trabajador/actualizar', 'Trabajador::actualizar');
    $routes->get('nuevo','Trabajador::nuevo');
    $routes->get('trabajador/modificartrabajador', 'Trabajador::index');

    // Rutas para Clientes
    $routes->post('cliente/insertar', 'Cliente::insertar');
    $routes->post('cliente/actualizar', 'Cliente::actualizar');
    $routes->get('nuevocliente','Cliente::nuevocliente');
    $routes->get('modificarcliente','Cliente::index');
    $routes->get('cliente/modificarcliente','Cliente::index');
    $routes->get('cliente/editarcliente/(:num)', 'Cliente::editar/$1');
    $routes->get('cliente/eliminar/(:num)', 'Cliente::eliminar/$1');

    // Rutas para Usuarios
    $routes->get( 'modificarusuario', 'Usuario::index');
    $routes->get('nuevousuario','Usuario::nuevousuario');
    $routes->post('usuario/insertar', 'Usuario::insertar');
    $routes->get('usuario/modificarusuario', 'Usuario::index');
    $routes->get('usuario/editarusuario/(:num)', 'Usuario::editar/$1');
    $routes->post('usuario/actualizar', 'Usuario::actualizar');
    $routes->get('usuario/eliminar/(:num)', 'Usuario::eliminar/$1');
    $routes->post('usuario/valida', 'Usuario::valida');

    // Rutas para Bodega
    $routes->get('bodega','Bodega::index');
    $routes->get('modificarbodega','Bodega::index');
    $routes->get('bodega/nuevabodega','Bodega::nuevabodega');
    $routes->post('bodega/insertar', 'Bodega::insertar');
    $routes->get('bodega/modificarbodega','Bodega::index');
    $routes->get('bodega/editarbodega/(:num)', 'Bodega::editar/$1');
    $routes->post('bodega/actualizar', 'Bodega::actualizar');
    $routes->get('bodega/eliminar/(:num)', 'Bodega::eliminar/$1');

    // Rutas para TipoProducto
    $routes->get('tipoproducto','TipoProducto::index');
    $routes->get('modificartipoproducto','TipoProducto::index');
    $routes->get('tipoproducto/nuevotipoproducto','TipoProducto::nuevotipoproducto');
    $routes->post('tipoproducto/insertar', 'TipoProducto::insertar');
    $routes->get('tipoproducto/modificartipoproducto','TipoProducto::index');
    $routes->get('tipoproducto/editartipoproducto/(:num)', 'TipoProducto::editar/$1');
    $routes->post('tipoproducto/actualizar', 'TipoProducto::actualizar');
    $routes->get('tipoproducto/eliminar/(:num)', 'TipoProducto::eliminar/$1');

    // Rutas para Seccion
    $routes->get('seccion','Seccion::index');
    $routes->get('modificarseccion','Seccion::index');
    $routes->get('seccion/nuevaseccion','Seccion::nuevaseccion');
    $routes->post('seccion/insertar', 'Seccion::insertar');
    $routes->get('seccion/modificarseccion','Seccion::index');
    $routes->get('seccion/editarseccion/(:num)', 'Seccion::editar/$1');
    $routes->post('seccion/actualizar', 'Seccion::actualizar');
    $routes->get('seccion/eliminar/(:num)', 'Seccion::eliminar/$1');

    // Rutas para TipoPago
    $routes->get('tipopago','TipoPago::index');
    $routes->get('modificartipopago','TipoPago::index');
    $routes->get('tipopago/nuevotipopago','TipoPago::nuevotipopago');
    $routes->post('tipopago/insertar', 'TipoPago::insertar');
    $routes->get('tipopago/modificartipopago', 'TipoPago::index');
    $routes->get('tipopago/editartipopago/(:num)', 'TipoPago::editar/$1');
    $routes->post('tipopago/actualizar', 'TipoPago::actualizar');
    $routes->get('tipopago/eliminar/(:num)', 'TipoPago::eliminar/$1');

    // Rutas para Proveedor
    $routes->get('proveedor','Proveedor::index');
    $routes->get('modificarproveedor','Proveedor::index');
    $routes->get('proveedor/nuevoproveedor','Proveedor::nuevoproveedor');
    $routes->post('proveedor/insertar', 'Proveedor::insertar');
    $routes->get('proveedor/modificarproveedor','Proveedor::index');
    $routes->get('proveedor/editarproveedor/(:num)', 'Proveedor::editar/$1');
    $routes->post('proveedor/actualizar', 'Proveedor::actualizar');
    $routes->get('proveedor/eliminar/(:num)', 'Proveedor::eliminar/$1');

    // Rutas para Documento
    $routes->get('documento','Documento::index');
    $routes->get('modificardocumento','Documento::index');
    $routes->get('documento/nuevodocumento','Documento::nuevodocumento');
    $routes->post('documento/insertar', 'Documento::insertar');
    $routes->get('documento/modificardocumento','Documento::index');
    $routes->get('documento/editardocumento/(:num)', 'Documento::editar/$1');
    $routes->post('documento/actualizar', 'Documento::actualizar');
    $routes->get('documento/eliminar/(:num)', 'Documento::eliminar/$1');

    $routes->get('egreso', 'EgresoController::index');
$routes->get('egreso/editar/(:num)', 'EgresoController::editar/$1');
$routes->post('egreso/insertar', 'EgresoController::insertar');
$routes->post('egreso/actualizar', 'EgresoController::actualizar');
$routes->get('egreso/eliminar/(:num)', 'EgresoController::eliminar/$1');
$routes->get('nuevoegreso', 'EgresoController::nuevo');
$routes->get('egreso_agregar', 'EgresoController::agregar');
$routes->post('egreso/guardar', 'Egreso::guardar');
$routes->post('egreso/guardar', 'EgresoController::guardar');

$routes->get('egreso', 'EgresoController::index');
$routes->post('egreso/guardar', 'EgresoController::guardar');
$routes->get('egreso/eliminar/(:num)', 'EgresoController::eliminar/$1');
$routes->get('egreso/editaregreso/(:num)', 'EgresoController::editaregreso/$1');

$routes->get('flujo', 'FlujoController::index');
$routes->post('flujo/actualizar', 'FlujoController::actualizar');
$routes->get('flujo/detalle', 'FlujoController::detalle');
$routes->get('flujo/egreso', 'EgresoController::index');
$routes->post('flujo/egreso/guardar', 'EgresoController::guardar');
$routes->get('flujo/egreso', 'EgresoController::index');
$routes->get('flujo/insertar', 'EgresoController::agregar');
$routes->post('flujo/insertar', 'EgresoController::insertar');
$routes->post('flujo', 'FlujoController::agregarSaldo');
$routes->get('flujo/eliminar/(:num)', 'FlujoController::eliminar/$1');

$routes->get('ingreso', 'IngresoController::index');
$routes->get('ingreso/editar/(:num)', 'IngresoController::editar/$1');
$routes->post('ingreso/insertar', 'IngresoController::insertar');
$routes->post('ingreso/actualizar', 'IngresoController::actualizar');
$routes->get('ingreso/eliminar/(:num)', 'IngresoController::eliminar/$1');
$routes->get('nuevoingreso', 'IngresoController::nuevo');
$routes->get('ingreso/agregar', 'IngresoController::agregar');
$routes->get('ingreso/insertar', 'IngresoController::insertar');

$routes->get('flujo/ingreso', 'IngresoController::index');
$routes->get('flujo/insertar', 'IngresoController::agregar');
$routes->post('flujo/insertar', 'IngresoController::insertar');
$routes->post('flujo/eliminar', 'IngresoController::eliminar');

$routes->post('flujo', 'Flujo::index');

$routes->post('flujo/agregarSaldo', 'FlujoController::agregarSaldo');

$routes->get('venta','VentaController::index');
$routes->get('modificarventa','VentaController::index');
$routes->get('venta/nuevaventa','VentaController::nuevaventa');
$routes->post('venta/insertar', 'VentaController::insertar');
$routes->get('venta/modificarventa','VentaController::index');
$routes->get('venta/editarventa/(:num)', 'VentaController::editar/$1');
$routes->post('venta/actualizar', 'VentaController::actualizar');
$routes->get('venta/eliminar/(:num)', 'VentaController::eliminar/$1');

$routes->get('compra','CompraController::index');
$routes->get('modificarcompra','CompraController::index');
$routes->get('compra/nuevacompra','CompraController::nuevacompra');
$routes->post('compra/insertar', 'CompraController::insertar');
$routes->get('compra/modificarcompra','CompraController::index');
$routes->get('compra/editarcompra/(:num)', 'CompraController::editar/$1');
$routes->post('compra/actualizar', 'CompraController::actualizar');
$routes->get('compra/eliminar/(:num)', 'CompraController::eliminar/$1');
$routes->post('compra/guardar', 'CompraController::guardar');

$routes->get('VentaController/obtenerCliente/(:segment)', 'VentaController::obtenerCliente/$1');
$routes->get('/productos', 'VentaController@obtenerProductos');
$routes->get('/productos/buscar', 'VentaController::buscarProductos');
$routes->post('buscarProducto', 'VentaController::buscarProducto');
$routes->post('venta/guardar', 'VentaController::guardar');
$routes->get('venta/nuevaventa', 'VentaController::nuevaVenta');
$routes->post('venta/guardar', 'VentaController::guardar');

});

// Rutas no protegidas
$routes->get('bienvenida','Bienvenida::index');
$routes->get('/logout', 'Logout::logout');



