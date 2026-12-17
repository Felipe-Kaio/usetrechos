<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="pagina-produto">
    <div class="container">
        <div class="produto-container">
            <div class="produto-imagem">
                <img src="<?= base_url('assets/img/' . $produto['imagem']) ?>" alt="<?= esc($produto['nome']) ?>">
            </div>
            <div class="produto-info">
                <h1>
                    <?= esc($produto['nome']) ?>
                </h1>
                <p>
                    R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?>
                </p>
                <p>
                    <?= esc($produto['descricao']) ?>
                </p>
                <a href="<?= site_url('carrinho/adicionar/' . (int) $produto['id']) ?>">
                    <button type="button">Adicionar ao Carrinho</button>
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
