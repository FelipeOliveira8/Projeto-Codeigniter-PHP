<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index()
    {
        $veiculoModel   = model('VeiculoModel');
        $marcaModel     = model('MarcaModel');
        $categoriaModel = model('CategoriaModel');

        $data = [
            'totalVeiculos'   => $veiculoModel->countAll(),
            'totalMarcas'     => $marcaModel->countAll(),
            'totalCategorias' => $categoriaModel->countAll(),
        ];

        return view('admin/home', $data);
    }
}