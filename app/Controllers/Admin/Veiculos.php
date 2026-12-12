<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Veiculos extends BaseController
{
    public function index()
    {
        $veiculoModel = model('VeiculoModel');

        $data = [
            'veiculos' => $veiculoModel->getVeiculosComRelacionamentos(),
            'msg'      => session()->getFlashdata('msg'),
            'tipoMsg'  => session()->getFlashdata('tipoMsg') ?? 'success',
        ];

        return view('admin/veiculos/index', $data);
    }

    public function novo()
    {
        $veiculoModel   = model('VeiculoModel');
        $marcaModel     = model('MarcaModel');
        $categoriaModel = model('CategoriaModel');

        $data = [
            'veiculo'    => null,
            'marcas'     => $marcaModel->orderBy('nome', 'ASC')->findAll(),
            'categorias' => $categoriaModel->orderBy('nome', 'ASC')->findAll(),
            'msg'        => null,
        ];

        if ($this->request->is('post')) {
            $dados = [
                'marca_id'      => $this->request->getPost('marca_id'),
                'categoria_id'  => $this->request->getPost('categoria_id'),
                'modelo'        => $this->request->getPost('modelo'),
                'ano'           => $this->request->getPost('ano'),
                'preco'         => $this->request->getPost('preco'),
                'quilometragem' => $this->request->getPost('quilometragem'),
                'combustivel'   => $this->request->getPost('combustivel'),
                'cambio'        => $this->request->getPost('cambio'),
                'cor'           => $this->request->getPost('cor'),
                'descricao'     => $this->request->getPost('descricao'),
                'imagem'        => $this->processarUploadImagem(),
            ];

            if ($veiculoModel->insert($dados)) {
                return redirect()->to('admin/veiculos')
                    ->with('msg', 'Veículo cadastrado com sucesso.')
                    ->with('tipoMsg', 'success');
            }

            $data['msg'] = 'Erro ao cadastrar veículo.';
        }

        return view('admin/veiculos/form', $data);
    }

    public function editar($id)
    {
        $veiculoModel   = model('VeiculoModel');
        $marcaModel     = model('MarcaModel');
        $categoriaModel = model('CategoriaModel');

        $veiculo = $veiculoModel->find($id);

        if (!$veiculo) {
            return redirect()->to('admin/veiculos')
                ->with('msg', 'Veículo não encontrado.')
                ->with('tipoMsg', 'error');
        }

        $data = [
            'veiculo'    => $veiculo,
            'marcas'     => $marcaModel->orderBy('nome', 'ASC')->findAll(),
            'categorias' => $categoriaModel->orderBy('nome', 'ASC')->findAll(),
            'msg'        => null,
        ];

        if ($this->request->is('post')) {
            $novaImagem = $this->processarUploadImagem();

            $dados = [
                'marca_id'      => $this->request->getPost('marca_id'),
                'categoria_id'  => $this->request->getPost('categoria_id'),
                'modelo'        => $this->request->getPost('modelo'),
                'ano'           => $this->request->getPost('ano'),
                'preco'         => $this->request->getPost('preco'),
                'quilometragem' => $this->request->getPost('quilometragem'),
                'combustivel'   => $this->request->getPost('combustivel'),
                'cambio'        => $this->request->getPost('cambio'),
                'cor'           => $this->request->getPost('cor'),
                'descricao'     => $this->request->getPost('descricao'),
                'imagem'        => $novaImagem ?? $veiculo->imagem,
            ];

            if ($veiculoModel->update($id, $dados)) {
                if ($novaImagem && !empty($veiculo->imagem) && is_file(FCPATH . $veiculo->imagem)) {
                    unlink(FCPATH . $veiculo->imagem);
                }

                return redirect()->to('admin/veiculos')
                    ->with('msg', 'Veículo atualizado com sucesso.')
                    ->with('tipoMsg', 'success');
            }

            $data['msg'] = 'Erro ao atualizar veículo.';
        }

        return view('admin/veiculos/form', $data);
    }

    public function excluir($id)
    {
        $veiculoModel = model('VeiculoModel');
        $veiculo = $veiculoModel->find($id);

        if ($veiculo) {
            if (!empty($veiculo->imagem) && is_file(FCPATH . $veiculo->imagem)) {
                unlink(FCPATH . $veiculo->imagem);
            }

            $veiculoModel->delete($id);

            return redirect()->to('admin/veiculos')
                ->with('msg', 'Veículo excluído com sucesso.')
                ->with('tipoMsg', 'success');
        }

        return redirect()->to('admin/veiculos')
            ->with('msg', 'Veículo não encontrado.')
            ->with('tipoMsg', 'error');
    }

    private function processarUploadImagem(): ?string
    {
        $arquivo = $this->request->getFile('imagem');

        if ($arquivo && $arquivo->isValid() && !$arquivo->hasMoved()) {
            $pastaDestino = FCPATH . 'uploads/veiculos';

            if (!is_dir($pastaDestino)) {
                mkdir($pastaDestino, 0775, true);
            }

            $novoNome = $arquivo->getRandomName();
            $arquivo->move($pastaDestino, $novoNome);

            return 'uploads/veiculos/' . $novoNome;
        }

        return null;
    }
}