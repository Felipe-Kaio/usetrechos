<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $total = 0.0; ?>

<div class="container carrinho-container">
    <h1>Seu Carrinho</h1>

    <?php if (! empty($carrinho)): ?>
        <?php foreach ($carrinho as $item): ?>
            <?php
                $produto    = $item['produto'];
                $quantidade = (int) $item['quantidade'];
                $subtotal   = ((float) $produto['preco']) * $quantidade;
                $total     += $subtotal;
            ?>
            <div class="card-carrinho">
                <img src="<?= base_url('assets/img/' . $produto['imagem']) ?>" alt="<?= esc($produto['nome']) ?>">
                <div class="info-carrinho">
                    <h3>
                        <?= esc($produto['nome']) ?>
                    </h3>
                    <p>
                        R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?>
                    </p>
                    <div class="quantidade-box">
                        <a href="<?= site_url('carrinho/diminuir/' . (int) $produto['id']) ?>">
                            <button type="button">-</button>
                        </a>
                        <span>
                            <?= $quantidade ?>
                        </span>
                        <a href="<?= site_url('carrinho/aumentar/' . (int) $produto['id']) ?>">
                            <button type="button">+</button>
                        </a>
                    </div>
                    <p class="subtotal">
                        Subtotal: R$ <?= number_format($subtotal, 2, ',', '.') ?>
                    </p>
                    <a
                        class="btn-remover"
                        href="<?= site_url('carrinho/remover/' . (int) $produto['id']) ?>"
                    >
                        Remover
                    </a>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="total-carrinho">
            <h2>
                Total: R$ <?= number_format($total, 2, ',', '.') ?>
            </h2>

            <a href="<?= site_url('checkout') ?>">
                <button type="button" class="btn-finalizar">
                    Finalizar Compra
                </button>
            </a>
        </div>
    <?php else: ?>
        <div class="carrinho-vazio">
            <h2>
                Seu carrinho está vazio
            </h2>
            <p>
                Adicione produtos para continuar comprando.
            </p>
            <a href="<?= site_url('produtos') ?>" class="btn-voltar-loja">
                Voltar para loja
            </a>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
