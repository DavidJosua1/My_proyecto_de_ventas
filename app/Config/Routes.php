<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

$routes->get('admin', 'Admin::index');

$routes->get('vendedor', 'Vendedor::index');
$routes->get('vistaAgregarVendedor', 'Admin::indexAgregar');
$routes->post('guardarVendedor', 'Admin::GuardarVendedor');

$routes->get('crearCuenta', 'Cliente::CrearCuenta');
$routes->post('guardarCuenta', 'Cliente::GuardarCuenta');
$routes->get('cliente', 'Cliente::index');

$routes->get('producto/detalle/(:num)', 'Producto::detalle/$1');

$routes->get('agregarProducto/(:num)', 'Carrito::agregar/$1');
$routes->get('indexProducto', 'Carrito::index');
$routes->get('eliminarProducto/(:num)', 'Carrito::eliminar/$1');

$routes->get('finalizarCompra', 'Venta::comprar/$1');

$routes->get('compra/exitosa', 'Venta::exitosa');
$routes->get('reporte/venta', 'Reporte::venta');

/* ==============================
   🧑‍💼 VENDEDOR
============================== */

// Dashboard
$routes->get('/vendedor', 'Vendedor::index');

// Productos del vendedor
$routes->get('/vendedor/productos', 'Vendedor::productos');

// Crear producto
$routes->get('/vendedor/producto/nuevo', 'Vendedor::nuevoProducto');
$routes->post('/vendedor/producto/guardar', 'Vendedor::guardarProducto');

// Editar producto
$routes->get('/vendedor/producto/editar/(:num)', 'Vendedor::editarProducto/$1');
$routes->post('/vendedor/producto/actualizar/(:num)', 'Vendedor::actualizarProducto/$1');

// Eliminar producto
$routes->get('/vendedor/producto/eliminar/(:num)', 'Vendedor::eliminarProducto/$1');
