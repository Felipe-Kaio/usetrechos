<?php

namespace App\Controllers;

use App\Models\ProdutoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Produtos extends BaseController
{
    public function index(): string
    {
        $produtoModel = new ProdutoModel();

        return view('produtos/index', [
            'pageTitle' => 'Produtos — Usetrechos',
            'produtos'  => $produtoModel->listarTodos(),
        ]);
    }

    public function show(int $id): string
    {
        $produtoModel = new ProdutoModel();
        $produto      = $produtoModel->find($id);

        if ($produto === null) {
            throw PageNotFoundException::forPageNotFound('Produto não encontrado.');
        }

        return view('produtos/show', [
            'pageTitle' => $produto['nome'] . ' — Usetrechos',
            'produto'   => $produto,
        ]);
    }
}
