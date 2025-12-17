<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
  protected $table = 'productos';           // Nombre de la tabla
  protected $primaryKey = 'id_producto';    // Clave primaria
  protected $allowedFields = [
    'nombre',
    'descripcion',
    'imagen',
    'precio',
    'stock',
    'estado',
    'id_usuario'
  ];


  // Traer todos los productos activos
  public function obtenerProductosActivos()
  {
    return $this->where('estado', 1)->findAll();
  }

  // Traer un producto por su ID
  public function obtenerProducto($id)
  {
    return $this->where('id_producto', $id)
      ->where('estado', 1)
      ->first();
  }
}
