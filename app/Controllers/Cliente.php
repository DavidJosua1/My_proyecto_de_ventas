<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\ClienteModel;

class Cliente extends BaseController
{
  public function index()
  {
    if (!session('logged_in') || session('rol') !== 'cliente') {
      return redirect()->to('/login');
    }

    return view('cliente/dashboard.php');
  }

  public function CrearCuenta()
  {
    return view('cliente/crearCuenta');
  }

  public function GuardarCuenta()
  {
    $nombre = $this->request->getPost('nombre');
    $correo = $this->request->getPost('correo');
    $telefono = $this->request->getPost('telefono');
    $direccion = $this->request->getPost('direccion');
    $usuario = $this->request->getPost('usuario');
    $password = $this->request->getPost('password');
    $password_confirm = $this->request->getPost('password_confirm');

    // Validar que las contraseñas coincidan
    if ($password !== $password_confirm) {
      return redirect()->back()->with('error', 'Las contraseñas no coinciden');
    }

    $usuarioModel = new UsuarioModel();
    $clienteModel = new ClienteModel();

    // Verificar si el usuario ya existe
    if ($usuarioModel->obtenerUsuario($usuario)) {
      return redirect()->back()->with('error', 'El nombre de usuario ya existe');
    }

    // Guardar en tabla usuarios
    $usuarioModel->save([
      'nombre' => $nombre,
      'usuario' => $usuario,
      'password' => password_hash($password, PASSWORD_DEFAULT),
      'rol' => 'cliente',
      'estado' => 1
    ]);


    $idUsuario = $usuarioModel->insertID();

    // Guardar en tabla clientes
    $clienteModel->save([
      'id_usuario' => $idUsuario,
      'nombre' => $nombre,
      'correo' => $correo,
      'telefono' => $telefono,
      'direccion' => $direccion,
      'estado' => 1
    ]);

    return redirect()->to('/login')->with('success', 'Cuenta creada correctamente, ahora puedes iniciar sesión');
  }

}