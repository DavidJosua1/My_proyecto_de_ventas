<?php

namespace App\Controllers;

use App\Models\ProductoModel;

class Home extends BaseController
{
    public function index(): string
    {
        $productoModel = new ProductoModel();

        $data['productos'] = $productoModel->where('estado', 1)->findAll();

        return view('index.php', $data);
    }
}
