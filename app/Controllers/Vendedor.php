<?php

namespace App\Controllers;

use App\Models\ProductoModel;
class Vendedor extends BaseController
{
    public function index()
    {
        if (!session('logged_in') || session('rol') !== 'vendedor') {
            return redirect()->to('/login');
        }

        $productoModel = new ProductoModel();

        $productos = $productoModel
            ->where('id_usuario', session('id_usuario'))
            ->findAll();

        return view('vendedor/productos', [
            'productos' => $productos
        ]);
    }
    public function productos()
    {
        if (!session('logged_in') || session('rol') !== 'vendedor') {
            return redirect()->to('/login');
        }

        $productoModel = new ProductoModel();

        $productos = $productoModel
            ->where('id_usuario', session('id_usuario'))
            ->findAll();

        return view('vendedor/productos', compact('productos'));
    }
    public function nuevoProducto()
    {
        return view('vendedor/nuevo_producto');
    }

    public function guardarProducto()
    {
        $productoModel = new ProductoModel();

        $imagen = $this->request->getFile('imagen');

        if (!$imagen || !$imagen->isValid()) {
            return redirect()->back()->with('error', 'Imagen inválida');
        }

        // Nombre único para la imagen
        $nombreImagen = $imagen->getRandomName();

        // Mover imagen
        $imagen->move('uploads/productos', $nombreImagen);

        $productoModel->insert([
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio' => $this->request->getPost('precio'),
            'stock' => $this->request->getPost('stock'),
            'imagen' => $nombreImagen,
            'estado' => 1,
            'id_usuario' => session('id_usuario')
        ]);

        return redirect()->to('/vendedor/productos')
            ->with('success', 'Producto agregado correctamente');
    }

    public function editarProducto($id)
    {
        $productoModel = new ProductoModel();

        $producto = $productoModel
            ->where('id_producto', $id)
            ->where('id_usuario', session('id_usuario'))
            ->first();

        if (!$producto) {
            return redirect()->to('/vendedor/productos');
        }

        return view('vendedor/editar_producto', compact('producto'));
    }

    public function actualizarProducto($id)
    {
        $productoModel = new ProductoModel();

        $producto = $productoModel->find($id);

        if ($producto['id_usuario'] != session('id_usuario')) {
            return redirect()->to('/vendedor/productos');
        }

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio' => $this->request->getPost('precio'),
            'stock' => $this->request->getPost('stock')
        ];

        $imagen = $this->request->getFile('imagen');

        if ($imagen && $imagen->isValid()) {
            $nombreImagen = $imagen->getRandomName();
            $imagen->move('uploads/productos', $nombreImagen);

            // eliminar imagen anterior
            if ($producto['imagen']) {
                @unlink('uploads/productos/' . $producto['imagen']);
            }

            $data['imagen'] = $nombreImagen;
        }

        $productoModel->update($id, $data);

        return redirect()->to('/vendedor/productos')
            ->with('success', 'Producto actualizado');
    }

    public function eliminarProducto($id)
    {
        $productoModel = new ProductoModel();

        $producto = $productoModel->find($id);

        if (!$producto || $producto['id_usuario'] != session('id_usuario')) {
            return redirect()->to('/vendedor/productos');
        }

        // Borrar la imagen del servidor si existe
        if (!empty($producto['imagen']) && file_exists(FCPATH . 'uploads/productos/' . $producto['imagen'])) {
            unlink(FCPATH . 'uploads/productos/' . $producto['imagen']);
        }

        // Eliminar producto de la base de datos
        $productoModel->delete($id);

        return redirect()->back()->with('success', 'Producto eliminado correctamente');
    }



}
