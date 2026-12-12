<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Marcas extends BaseController
{
    public function index()
    {
        $marcaModel = model('MarcaModel');

        $data = [
            'marcas'  => $marcaModel->orderBy('nome', 'ASC')->findAll(),
            'msg'     => session()->getFlashdata('msg'),
            'tipoMsg' => session()->getFlashdata('tipoMsg') ?? 'success',
        ];

        return view('admin/marcas/index', $data);
    }

    public function novo()
    {
        $marcaModel = model('MarcaModel');
        $data = [
            'marca' => null,
            'msg'   => null,
        ];

        if ($this->request->is('post')) {
            $dados = [
                'nome' => $this->request->getPost('nome'),
            ];

            if ($marcaModel->insert($dados)) {
                return redirect()->to('admin/marcas')
                    ->with('msg', 'Marca cadastrada com sucesso.')
                    ->with('tipoMsg', 'success');
            }

            $data['msg'] = 'Erro ao cadastrar marca.';
        }

        return view('admin/marcas/form', $data);
    }

    public function editar($id)
    {
        $marcaModel = model('MarcaModel');
        $marca = $marcaModel->find($id);

        if (!$marca) {
            return redirect()->to('admin/marcas')
                ->with('msg', 'Marca não encontrada.')
                ->with('tipoMsg', 'error');
        }

        $data = [
            'marca' => $marca,
            'msg'   => null,
        ];

        if ($this->request->is('post')) {
            $dados = [
                'nome' => $this->request->getPost('nome'),
            ];

            if ($marcaModel->update($id, $dados)) {
                return redirect()->to('admin/marcas')
                    ->with('msg', 'Marca atualizada com sucesso.')
                    ->with('tipoMsg', 'success');
            }

            $data['msg'] = 'Erro ao atualizar marca.';
        }

        return view('admin/marcas/form', $data);
    }

    public function excluir($id)
    {
        $marcaModel   = model('MarcaModel');
        $veiculoModel = model('VeiculoModel');

        $vinculados = $veiculoModel->where('marca_id', $id)->countAllResults();

        if ($vinculados > 0) {
            return redirect()->to('admin/marcas')
                ->with('msg', 'Não é possível excluir esta marca pois existem veículos vinculados.')
                ->with('tipoMsg', 'error');
        }

        if ($marcaModel->delete($id)) {
            return redirect()->to('admin/marcas')
                ->with('msg', 'Marca excluída com sucesso.')
                ->with('tipoMsg', 'success');
        }

        return redirect()->to('admin/marcas')
            ->with('msg', 'Erro ao excluir marca.')
            ->with('tipoMsg', 'error');
    }
}