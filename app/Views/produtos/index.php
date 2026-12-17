<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="pagina-produtos">
    <div class="produtos-header">
        <span class="section-eyebrow">CATÁLOGO COMPLETO • 2026</span>
        <h1>NOSSAS PEÇAS</h1>
        <p class="produtos-serif-sub">
            Curadoria de streetwear rústico e elegante. Modelagens estruturadas para quem veste identidade.
        </p>
    </div>

    <div class="produtos-grid">
        <?php if (! empty($produtos)): ?>
            <?php foreach ($produtos as $produto): ?>
                <article class="editorial-card">
                    <a href="<?= site_url('produto/' . (int) $produto['id']) ?>" class="editorial-card-media">
                        <img src="<?= base_url('assets/img/' . $produto['imagem']) ?>" alt="<?= esc($produto['nome']) ?>">
                        <span class="card-badge">USETRECHOS</span>
                    </a>
                    <div class="editorial-card-body">
                        <div class="card-meta-row">
                            <h3><?= esc($produto['nome']) ?></h3>
                            <span class="card-price">
                                R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?>
                            </span>
                        </div>

                        <div class="produto-card-actions">
                            <a href="<?= site_url('produto/' . (int) $produto['id']) ?>" class="btn-editorial-outline w-100">
                                Ver Detalhes
                            </a>
                            <a href="<?= site_url('carrinho/adicionar/' . (int) $produto['id']) ?>" class="btn-editorial-dark w-100">
                                Adicionar ao Carrinho
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="produtos-vazio">
                <p>Nenhum produto cadastrado no momento.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
