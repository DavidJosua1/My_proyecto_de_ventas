<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function index()
    {   
        
        return view('auth/login');
    }

    public function login()
    {
        $usuario = $this->request->getPost('usuario');
        $password = $this->request->getPost('password');

        $model = new UsuarioModel();
        $user = $model->obtenerUsuario($usuario);

        if ($user && password_verify($password, $user['password'])) {

            session()->set([
                'id_usuario' => $user['id_usuario'],
                'nombre' => $user['nombre'],
                'rol' => $user['rol'],
                'logged_in' => true
            ]);

            // 🔑 AQUÍ DECIDE A QUÉ VISTA IR
            if ($user['rol'] === 'admin') {
                return redirect()->to('/admin');
            } else if ($user['rol'] === 'vendedor') {
                return redirect()->to('/vendedor');
            } else {
                $clienteModel = new \App\Models\ClienteModel();
                $cliente = $clienteModel
                    ->where('id_usuario', $user['id_usuario'])
                    ->first();

                session()->set('id_cliente', $cliente['id_cliente']);
                return redirect()->to('/');
            }
        }

        return redirect()->to('/login')->with('error', 'Credenciales incorrectas');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
