<?php

namespace App\Controllers;

class Checkout extends BaseController
{
    public function index(): string
    {
        /** @var array<int, array{produto: array<string, mixed>, quantidade: int}> $carrinho */
        $carrinho = session()->get('carrinho') ?? [];

        $total = 0.0;
        foreach ($carrinho as $item) {
            $total += ((float) $item['produto']['preco']) * ((int) $item['quantidade']);
        }

        return view('checkout/index', [
            'pageTitle' => 'Finalização de Compra — Usetrechos',
            'carrinho'  => $carrinho,
            'total'     => $total,
        ]);
    }
}
