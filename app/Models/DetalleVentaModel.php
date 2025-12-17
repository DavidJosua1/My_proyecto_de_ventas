<?php

namespace App\Models;

use CodeIgniter\Model;

class DetalleVentaModel extends Model
{
    protected $table = 'detalle_venta';
    protected $primaryKey = 'id_detalle';

    protected $allowedFields = [
        'id_venta',
        'id_producto',
        'cantidad',
        'precio_unitario',
        'subtotal'
    ];
    public function obtenerDetallePorVenta($idVenta)
    {
        return $this->select('detalle_venta.*, productos.nombre AS producto')
            ->join('productos', 'productos.id_producto = detalle_venta.id_producto')
            ->where('detalle_venta.id_venta', $idVenta)
            ->findAll();
    }

    protected $useTimestamps = false;
}
