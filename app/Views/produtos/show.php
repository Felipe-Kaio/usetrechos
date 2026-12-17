<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="pagina-produto">
    <div class="produto-breadcrumb">
        <a href="<?= site_url('/') ?>">Home</a>
        <span>/</span>
        <a href="<?= site_url('produtos') ?>">Coleção</a>
        <span>/</span>
        <span><?= esc($produto['nome']) ?></span>
    </div>

    <div class="produto-container">
        <div class="produto-imagem">
            <img src="<?= base_url('assets/img/' . $produto['imagem']) ?>" alt="<?= esc($produto['nome']) ?>">
        </div>

        <div class="produto-info">
            <span class="section-eyebrow">EDIÇÃO USETRECHOS</span>
            <h1><?= esc($produto['nome']) ?></h1>

            <p class="produto-preco">
                R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?>
            </p>

            <div class="produto-divider"></div>

            <p class="produto-descricao">
                <?= esc($produto['descricao']) ?>
            </p>

            <ul class="produto-specs">
                <li>Modelagem autoral com caimento estruturado</li>
                <li>Tecido encorpado de toque rústico e acabamento nobre</li>
                <li>Envio rápido e troca facilitada em até 15 dias</li>
            </ul>

            <div class="produto-actions">
                <a href="<?= site_url('carrinho/adicionar/' . (int) $produto['id']) ?>" class="btn-editorial-dark w-100">
                    Adicionar ao Carrinho
                </a>
                <a href="<?= site_url('produtos') ?>" class="btn-editorial-outline w-100">
                    Voltar para Coleção
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
