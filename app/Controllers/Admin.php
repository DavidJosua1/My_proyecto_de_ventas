<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Admin extends BaseController
{
  public function index()
  {
    if (!session('logged_in') || session('rol') !== 'admin') {
      return redirect()->to('/login');
    }

    return view('admin/dashboard');
  }

  public function indexAgregar()
  {
    if (!session('logged_in') || session('rol') !== 'admin') {
      return redirect()->to('/login');
    }

    return view('admin/indexAgregar_view.php');
  }
  public function GuardarVendedor()
  {
    if (!session('logged_in') || session('rol') !== 'admin') {
      return redirect()->to('/login');
    }

    $nombre = $this->request->getPost('nombre');
    $usuario = $this->request->getPost('usuario');
    $password = $this->request->getPost('password');

    $model = new UsuarioModel();

    // Verificar si el usuario ya existe
    if ($model->obtenerUsuario($usuario)) {
      return redirect()->to('/vistaAgregarVendedor')->with('error', 'Usuario ya existe');
    }

    // Guardar en la base de datos
    $model->save([
      'nombre' => $nombre,
      'usuario' => $usuario,
      'password' => password_hash($password, PASSWORD_DEFAULT),
      'rol' => 'vendedor',
      'estado' => 1
    ]);

    return redirect()->to('/vistaAgregarVendedor')->with('success', 'Vendedor creado correctamente');
  }
}
