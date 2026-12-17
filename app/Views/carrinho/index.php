<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $total = 0.0; ?>

<section class="pagina-carrinho">
    <div class="carrinho-container">
        <div class="carrinho-header">
            <span class="section-eyebrow">SACOLA DE COMPRAS</span>
            <h1>SEU CARRINHO</h1>
        </div>

        <?php if (! empty($carrinho)): ?>
            <div class="carrinho-layout">
                <div class="carrinho-lista">
                    <?php foreach ($carrinho as $item): ?>
                        <?php
                            $produto    = $item['produto'];
                            $quantidade = (int) $item['quantidade'];
                            $subtotal   = ((float) $produto['preco']) * $quantidade;
                            $total     += $subtotal;
                        ?>
                        <article class="card-carrinho">
                            <a href="<?= site_url('produto/' . (int) $produto['id']) ?>" class="carrinho-thumb">
                                <img src="<?= base_url('assets/img/' . $produto['imagem']) ?>" alt="<?= esc($produto['nome']) ?>">
                            </a>

                            <div class="info-carrinho">
                                <div class="info-carrinho-top">
                                    <h3><?= esc($produto['nome']) ?></h3>
                                    <span class="preco-unitario">
                                        R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?>
                                    </span>
                                </div>

                                <div class="carrinho-controles">
                                    <div class="quantidade-box">
                                        <a href="<?= site_url('carrinho/diminuir/' . (int) $produto['id']) ?>" aria-label="Diminuir quantidade">
                                            <button type="button">&minus;</button>
                                        </a>
                                        <span><?= $quantidade ?></span>
                                        <a href="<?= site_url('carrinho/aumentar/' . (int) $produto['id']) ?>" aria-label="Aumentar quantidade">
                                            <button type="button">+</button>
                                        </a>
                                    </div>

                                    <p class="subtotal">
                                        Subtotal: <strong>R$ <?= number_format($subtotal, 2, ',', '.') ?></strong>
                                    </p>
                                </div>

                                <a class="btn-remover" href="<?= site_url('carrinho/remover/' . (int) $produto['id']) ?>">
                                    Remover peça
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <aside class="total-carrinho">
                    <span class="section-eyebrow">RESUMO DO PEDIDO</span>
                    <div class="resumo-linha">
                        <span>Subtotal</span>
                        <span>R$ <?= number_format($total, 2, ',', '.') ?></span>
                    </div>
                    <div class="resumo-linha">
                        <span>Entrega</span>
                        <span>Calculada no checkout</span>
                    </div>
                    <div class="resumo-divider"></div>
                    <div class="resumo-total">
                        <span>Total</span>
                        <strong>R$ <?= number_format($total, 2, ',', '.') ?></strong>
                    </div>

                    <a href="<?= site_url('checkout') ?>" class="btn-editorial-dark w-100">
                        Finalizar Compra
                    </a>
                    <a href="<?= site_url('produtos') ?>" class="btn-editorial-outline w-100 mt-3">
                        Continuar Comprando
                    </a>
                </aside>
            </div>
        <?php else: ?>
            <div class="carrinho-vazio">
                <span class="section-eyebrow">SACOLA VAZIA</span>
                <h2>Seu carrinho está vazio</h2>
                <p>Explore nossa curadoria de peças rústicas e elegantes para montar seu look.</p>
                <a href="<?= site_url('produtos') ?>" class="btn-editorial-dark">
                    Explorar Coleção
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
