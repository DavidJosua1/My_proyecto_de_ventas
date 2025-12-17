<?php

namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\DetalleVentaModel;
use App\Models\ProductoModel;

class Venta extends BaseController
{
  public function comprar()
  {
    // 1️⃣ Verificar sesión cliente
    if (!session('logged_in') || session('rol') !== 'cliente') {
      return redirect()->to('/login');
    }

    $cart = session('cart');



    if (!$cart || count($cart) == 0) {
      return redirect()->back()->with('error', 'Carrito vacío');
    }

    $ventaModel = new VentaModel();
    $detalleModel = new DetalleVentaModel();
    $productoModel = new ProductoModel();

    foreach ($cart as $item) {
      $producto = $productoModel->find($item['id_producto']);

      if (!$producto) {
        return redirect()->back()->with('error', 'Producto no existe');
      }

      if ($item['cantidad'] > $producto['stock']) {
        return redirect()->back()->with(
          'error',
          'Stock insuficiente para ' . $producto['nombre']
        );
      }
    }


    // 2️⃣ Calcular total
    $total = 0;
    foreach ($cart as $item) {
      $total += $item['precio'] * $item['cantidad'];
    }

    // 3️⃣ Guardar venta
    $idVenta = $ventaModel->insert([
      'id_cliente' => session('id_cliente'),
      'id_usuario' => session('id_usuario'), // quien atendió
      'total' => $total,
    ]);

    session()->set('ultima_venta', $idVenta);

    // 4️⃣ Guardar detalles
    foreach ($cart as $item) {
      $detalleModel->insert([
        'id_venta' => $idVenta,
        'id_producto' => $item['id_producto'],
        'cantidad' => $item['cantidad'],
        'precio_unitario' => $item['precio'],
        'subtotal' => $item['precio'] * $item['cantidad']
      ]);

      // 5️⃣ Descontar stock
      $producto = $productoModel->find($item['id_producto']);
      $productoModel->update($item['id_producto'], [
        'stock' => $producto['stock'] - $item['cantidad']
      ]);
    }

    // 6️⃣ Vaciar carrito
    session()->remove('cart');

    return redirect()->to('/compra/exitosa');
  }

  public function exitosa()
  {
    if (!session('logged_in') || session('rol') !== 'cliente') {
      return redirect()->to('/login');
    }

    if (!session('ultima_venta')) {
      return redirect()->to('/');
    }

    return view('venta/exitosa');
  }

}

