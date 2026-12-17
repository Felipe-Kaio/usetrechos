<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="pagina-produtos">
    <h1>Nossos Produtos</h1>

    <div class="container">
        <div class="row g-4">
            <?php if (! empty($produtos)): ?>
                <?php foreach ($produtos as $produto): ?>
                    <div class="col-md-4">
                        <div class="card-produto">
                            <a href="<?= site_url('produto/' . (int) $produto['id']) ?>">
                                <img src="<?= base_url('assets/img/' . $produto['imagem']) ?>" alt="<?= esc($produto['nome']) ?>">
                            </a>
                            <div class="info-produto">
                                <h3><?= esc($produto['nome']) ?></h3>
                                <p class="preco">
                                    R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?>
                                </p>
                                <a href="<?= site_url('carrinho/adicionar/' . (int) $produto['id']) ?>">
                                    <button type="button">Adicionar ao Carrinho</button>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhum produto cadastrado no momento.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
