<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use App\Models\ClienteModel;
use App\Models\VentaModel;        // Opcional: si quieres crear métodos para ventas
use App\Models\DetalleVentaModel; // Opcional: si quieres lógica separada

class Carrito extends BaseController
{
  // Mostrar productos en carrito
  public function index()
  {
    $cart = session()->get('cart') ?? [];
    return view('carrito/index', ['cart' => $cart]);
  }

  // Agregar producto al carrito
  public function agregar($id_producto)
  {
    $model = new ProductoModel();
    $producto = $model->obtenerProducto($id_producto);

    if (!$producto) {
      return redirect()->back()->with('error', 'Producto no encontrado');
    }

    if ($producto['stock'] <= 0) {
      return redirect()->back()->with('error', 'Producto sin stock');
    }

    $cart = session()->get('cart') ?? [];

    // Cantidad actual en carrito
    $cantidadActual = $cart[$id_producto]['cantidad'] ?? 0;

    // 🔒 Validar límite de stock
    if ($cantidadActual >= $producto['stock']) {
      return redirect()->back()->with('error', 'No hay más stock disponible');
    }

    // Agregar o sumar
    if (isset($cart[$id_producto])) {
      $cart[$id_producto]['cantidad']++;
    } else {
      $cart[$id_producto] = [
        'id_producto' => $producto['id_producto'],
        'nombre' => $producto['nombre'],
        'precio' => $producto['precio'],
        'cantidad' => 1
      ];
    }

    session()->set('cart', $cart);

    return redirect()->to('/indexProducto')->with('success', 'Producto agregado al carrito');
  }

  // Eliminar producto del carrito
  public function eliminar($id_producto)
  {
    $cart = session()->get('cart') ?? [];

    if (isset($cart[$id_producto])) {
      unset($cart[$id_producto]);
      session()->set('cart', $cart);
    }

    return redirect()->back()->with('success', 'Producto eliminado del carrito');
  }

  // Finalizar compra

}
