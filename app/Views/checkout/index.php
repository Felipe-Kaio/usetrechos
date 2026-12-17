<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="checkout-page">
    <h1>
        Finalização de Compra
    </h1>

    <?php if (! empty($carrinho)): ?>
        <p>
            Resumo do pedido: <strong><?= count($carrinho) ?></strong> item(ns) — Total de
            <strong>R$ <?= number_format((float) $total, 2, ',', '.') ?></strong>.
        </p>
    <?php endif; ?>

    <p>
        Em breve integraremos pagamentos.
    </p>

    <div class="mt-4">
        <a href="<?= site_url('carrinho') ?>" class="btn btn-outline-dark me-2">Voltar ao Carrinho</a>
        <a href="<?= site_url('produtos') ?>" class="btn btn-dark">Continuar Comprando</a>
    </div>
</div>

<?= $this->endSection() ?>
