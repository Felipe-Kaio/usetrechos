<?php

namespace App\Controllers;

use App\Models\ProdutoModel;

class Home extends BaseController
{
    public function index(): string
    {
        $produtoModel = new ProdutoModel();

        return view('home', [
            'pageTitle' => 'Usetrechos — Streetwear & Identidade',
            'produtos'  => $produtoModel->listarDestaques(3),
        ]);
    }
}
