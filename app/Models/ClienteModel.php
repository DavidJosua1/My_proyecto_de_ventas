<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
  // Nombre de la tabla
  protected $table = 'clientes';

  // Clave primaria
  protected $primaryKey = 'id_cliente';

  // Campos que se pueden insertar/actualizar
  protected $allowedFields = ['id_usuario', 'nombre', 'correo', 'telefono', 'direccion', 'estado'];

  // Opcional: habilitar timestamps si quieres que registre creación y actualización
  // protected $useTimestamps = true;
  // protected $createdField  = 'created_at';
  // protected $updatedField  = 'updated_at';
}
