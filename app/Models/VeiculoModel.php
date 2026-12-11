<?php

namespace App\Models;

use CodeIgniter\Model;

class VeiculoModel extends Model
{
    protected $table            = 'veiculos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'marca_id',
        'categoria_id',
        'modelo',
        'ano',
        'preco',
        'quilometragem',
        'combustivel',
        'cambio',
        'cor',
        'descricao',
        'imagem',
    ];
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps = false;

    public function getVeiculosComRelacionamentos(array $filtros = [])
    {
        $builder = $this->select('veiculos.*, marcas.nome AS marca_nome, categorias.nome AS categoria_nome')
            ->join('marcas', 'marcas.id = veiculos.marca_id')
            ->join('categorias', 'categorias.id = veiculos.categoria_id');

        if (!empty($filtros['busca'])) {
            $builder->groupStart()
                ->like('veiculos.modelo', $filtros['busca'])
                ->orLike('marcas.nome', $filtros['busca'])
                ->groupEnd();
        }

        if (!empty($filtros['marca_id'])) {
            $builder->where('veiculos.marca_id', $filtros['marca_id']);
        }

        if (!empty($filtros['categoria_id'])) {
            $builder->where('veiculos.categoria_id', $filtros['categoria_id']);
        }

        return $builder->orderBy('veiculos.id', 'DESC')->findAll();
    }

    public function getVeiculoDetalhes($id)
    {
        return $this->select('veiculos.*, marcas.nome AS marca_nome, categorias.nome AS categoria_nome')
            ->join('marcas', 'marcas.id = veiculos.marca_id')
            ->join('categorias', 'categorias.id = veiculos.categoria_id')
            ->where('veiculos.id', $id)
            ->first();
    }
}