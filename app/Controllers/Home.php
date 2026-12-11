<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $veiculoModel   = model('VeiculoModel');
        $marcaModel     = model('MarcaModel');
        $categoriaModel = model('CategoriaModel');

        $filtros = [
            'busca'        => $this->request->getGet('busca'),
            'marca_id'     => $this->request->getGet('marca_id'),
            'categoria_id' => $this->request->getGet('categoria_id'),
        ];

        $data = [
            'veiculos'   => $veiculoModel->getVeiculosComRelacionamentos($filtros),
            'marcas'     => $marcaModel->orderBy('nome', 'ASC')->findAll(),
            'categorias' => $categoriaModel->orderBy('nome', 'ASC')->findAll(),
            'filtros'    => $filtros,
        ];

        return view('home', $data);
    }

    public function detalhes($id)
    {
        $veiculoModel = model('VeiculoModel');
        $veiculo = $veiculoModel->getVeiculoDetalhes($id);

        if (!$veiculo) {
            return redirect()->to('/');
        }

        return view('veiculo_detalhes', ['veiculo' => $veiculo]);
    }
}