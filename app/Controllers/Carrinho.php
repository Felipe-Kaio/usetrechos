<?php

namespace App\Controllers;

use App\Models\ProdutoModel;
use CodeIgniter\HTTP\RedirectResponse;

class Carrinho extends BaseController
{
    private const SESSION_KEY = 'carrinho';

    public function index(): string
    {
        /** @var array<int, array{produto: array<string, mixed>, quantidade: int}> $carrinho */
        $carrinho = session()->get(self::SESSION_KEY) ?? [];

        return view('carrinho/index', [
            'pageTitle' => 'Seu Carrinho — Usetrechos',
            'carrinho'  => $carrinho,
        ]);
    }

    public function adicionar(int $id): RedirectResponse
    {
        $produtoModel = new ProdutoModel();
        $produto      = $produtoModel->find($id);

        if ($produto === null) {
            return redirect()->to(site_url('produtos'))->with('erro', 'Produto não encontrado.');
        }

        $carrinho = session()->get(self::SESSION_KEY) ?? [];

        if (isset($carrinho[$id])) {
            $carrinho[$id]['quantidade']++;
        } else {
            $carrinho[$id] = [
                'produto'    => $produto,
                'quantidade' => 1,
            ];
        }

        session()->set(self::SESSION_KEY, $carrinho);

        return redirect()->to(site_url('carrinho'));
    }

    public function aumentar(int $id): RedirectResponse
    {
        $carrinho = session()->get(self::SESSION_KEY) ?? [];

        if (isset($carrinho[$id])) {
            $carrinho[$id]['quantidade']++;
            session()->set(self::SESSION_KEY, $carrinho);
        }

        return redirect()->to(site_url('carrinho'));
    }

    public function diminuir(int $id): RedirectResponse
    {
        $carrinho = session()->get(self::SESSION_KEY) ?? [];

        if (isset($carrinho[$id])) {
            $carrinho[$id]['quantidade']--;
            if ($carrinho[$id]['quantidade'] <= 0) {
                unset($carrinho[$id]);
            }
            session()->set(self::SESSION_KEY, $carrinho);
        }

        return redirect()->to(site_url('carrinho'));
    }

    public function remover(int $id): RedirectResponse
    {
        $carrinho = session()->get(self::SESSION_KEY) ?? [];

        if (isset($carrinho[$id])) {
            unset($carrinho[$id]);
            session()->set(self::SESSION_KEY, $carrinho);
        }

        return redirect()->to(site_url('carrinho'));
    }

    public function limpar(): RedirectResponse
    {
        session()->remove(self::SESSION_KEY);

        return redirect()->to(site_url('carrinho'));
    }
}
