<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="checkout-page">
    <div class="checkout-card">
        <span class="section-eyebrow">CHECKOUT • USETRECHOS</span>
        <h1>Finalização de Compra</h1>

        <?php if (! empty($carrinho)): ?>
            <p class="checkout-summary">
                Resumo do pedido: <strong><?= count($carrinho) ?></strong> item(ns) &mdash; Total de
                <strong>R$ <?= number_format((float) $total, 2, ',', '.') ?></strong>.
            </p>
        <?php endif; ?>

        <p class="checkout-note">
            Em breve integraremos pagamentos diretamente por aqui.
        </p>

        <div class="checkout-actions">
            <a href="<?= site_url('carrinho') ?>" class="btn-editorial-outline">Voltar ao Carrinho</a>
            <a href="<?= site_url('produtos') ?>" class="btn-editorial-dark">Continuar Comprando</a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
