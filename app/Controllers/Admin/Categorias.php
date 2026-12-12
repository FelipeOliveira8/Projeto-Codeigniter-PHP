<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Categorias extends BaseController
{
    public function index()
    {
        $categoriaModel = model('CategoriaModel');

        $data = [
            'categorias' => $categoriaModel->orderBy('nome', 'ASC')->findAll(),
            'msg'        => session()->getFlashdata('msg'),
            'tipoMsg'    => session()->getFlashdata('tipoMsg') ?? 'success',
        ];

        return view('admin/categorias/index', $data);
    }

    public function novo()
    {
        $categoriaModel = model('CategoriaModel');
        $data = [
            'categoria' => null,
            'msg'       => null,
        ];

        if ($this->request->is('post')) {
            $dados = [
                'nome' => $this->request->getPost('nome'),
            ];

            if ($categoriaModel->insert($dados)) {
                return redirect()->to('admin/categorias')
                    ->with('msg', 'Categoria cadastrada com sucesso.')
                    ->with('tipoMsg', 'success');
            }

            $data['msg'] = 'Erro ao cadastrar categoria.';
        }

        return view('admin/categorias/form', $data);
    }

    public function editar($id)
    {
        $categoriaModel = model('CategoriaModel');
        $categoria = $categoriaModel->find($id);

        if (!$categoria) {
            return redirect()->to('admin/categorias')
                ->with('msg', 'Categoria não encontrada.')
                ->with('tipoMsg', 'error');
        }

        $data = [
            'categoria' => $categoria,
            'msg'       => null,
        ];

        if ($this->request->is('post')) {
            $dados = [
                'nome' => $this->request->getPost('nome'),
            ];

            if ($categoriaModel->update($id, $dados)) {
                return redirect()->to('admin/categorias')
                    ->with('msg', 'Categoria atualizada com sucesso.')
                    ->with('tipoMsg', 'success');
            }

            $data['msg'] = 'Erro ao atualizar categoria.';
        }

        return view('admin/categorias/form', $data);
    }

    public function excluir($id)
    {
        $categoriaModel = model('CategoriaModel');
        $veiculoModel   = model('VeiculoModel');

        $vinculados = $veiculoModel->where('categoria_id', $id)->countAllResults();

        if ($vinculados > 0) {
            return redirect()->to('admin/categorias')
                ->with('msg', 'Não é possível excluir esta categoria pois existem veículos vinculados.')
                ->with('tipoMsg', 'error');
        }

        if ($categoriaModel->delete($id)) {
            return redirect()->to('admin/categorias')
                ->with('msg', 'Categoria excluída com sucesso.')
                ->with('tipoMsg', 'success');
        }

        return redirect()->to('admin/categorias')
            ->with('msg', 'Erro ao excluir categoria.')
            ->with('tipoMsg', 'error');
    }
}