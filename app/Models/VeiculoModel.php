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

    public function getVeiculosComRelacionamentos()
    {
        return $this->select('veiculos.*, marcas.nome AS marca_nome, categorias.nome AS categoria_nome')
            ->join('marcas', 'marcas.id = veiculos.marca_id')
            ->join('categorias', 'categorias.id = veiculos.categoria_id')
            ->orderBy('veiculos.id', 'DESC')
            ->findAll();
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