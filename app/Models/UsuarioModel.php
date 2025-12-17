<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    protected $allowedFields = ['nombre','usuario','password','rol','estado'];

    public function obtenerUsuario($usuario)
    {
        return $this->where('usuario', $usuario)
                    ->where('estado', 1)
                    ->first();
    }
}
