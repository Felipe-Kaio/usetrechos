<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table            = 'produtos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nome', 'descricao', 'preco', 'imagem'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Retorna os produtos em destaque para a página inicial.
     *
     * @return list<array<string, mixed>>
     */
    public function listarDestaques(int $limit = 3): array
    {
        return $this->orderBy('id', 'ASC')->findAll($limit);
    }

    /**
     * Retorna todos os produtos do catálogo.
     *
     * @return list<array<string, mixed>>
     */
    public function listarTodos(): array
    {
        return $this->orderBy('id', 'ASC')->findAll();
    }
}
