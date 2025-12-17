<?php

namespace App\Models;

use CodeIgniter\Model;

class VentaModel extends Model
{
    protected $table = 'ventas';
    protected $primaryKey = 'id_venta';

    protected $allowedFields = [
        'id_cliente',
        'id_usuario',
        'fecha',
        'total'
    ];
    public function obtenerVentasConCliente()
    {
        return $this->select('ventas.*, clientes.nombre AS cliente')
            ->join('clientes', 'clientes.id_cliente = ventas.id_cliente')
            ->orderBy('ventas.id_venta', 'DESC')
            ->findAll();
    }

    protected $useTimestamps = false; // porque usas CURRENT_TIMESTAMP en SQL
}
