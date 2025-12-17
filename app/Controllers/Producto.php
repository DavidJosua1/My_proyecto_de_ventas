<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use App\Models\UsuarioModel;

class Producto extends BaseController
{
    public function detalle($id)
    {
        $productoModel = new ProductoModel();
        $usuarioModel = new UsuarioModel(); // Tu modelo de usuarios

        $producto = $productoModel->find($id);

        if (!$producto) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Producto no encontrado');
        }

        // Obtener nombre del autor
        $usuario = $usuarioModel->find($producto['id_usuario']);
        $producto['author'] = $usuario ? $usuario['nombre'] : 'Desconocido';

        return view('producto/detalle', ['producto' => $producto]);
    }

}
