<?php
$carrinhoSessao = session()->get('carrinho') ?? [];
$cartCount = 0;
foreach ($carrinhoSessao as $item) {
    $cartCount += (int) ($item['quantidade'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Usetrechos — Streetwear Rústico & Elegante') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,600&family=DM+Sans:wght@300;400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/global.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/header.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/footer.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/home.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/produtos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/carrinho.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/produto.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/checkout.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/responsive.css') ?>">

    <link rel="icon" href="<?= base_url('assets/img/logotrechos.png') ?>" type="image/png">
</head>

<body>
    <header class="site-header">
        <nav class="navbar-editorial">
            <div class="nav-inner">
                <ul class="nav-group nav-left">
                    <li><a href="<?= site_url('/') ?>">Home</a></li>
                    <li><a href="<?= site_url('produtos') ?>">Coleção</a></li>
                    <li><a href="<?= site_url('produtos') ?>#pecas">Essenciais</a></li>
                </ul>

                <a class="brand-wordmark" href="<?= site_url('/') ?>">
                    <span class="brand-ornament" aria-hidden="true">✦</span>
                    USETRECHOS
                </a>

                <ul class="nav-group nav-right">
                    <li><a href="https://www.instagram.com/usetrechos/" target="_blank" rel="noopener noreferrer">Instagram</a></li>
                    <li>
                        <a href="<?= site_url('carrinho') ?>" class="nav-cart-link">
                            Carrinho (<?= $cartCount ?>)
                        </a>
                    </li>
                </ul>

                <button class="nav-mobile-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#mobileEditorialNav" aria-controls="mobileEditorialNav" aria-expanded="false" aria-label="Abrir menu">
                    <span></span>
                    <span></span>
                </button>
            </div>

            <div class="collapse nav-mobile-drawer" id="mobileEditorialNav">
                <ul class="nav-mobile-list">
                    <li><a href="<?= site_url('/') ?>">Home</a></li>
                    <li><a href="<?= site_url('produtos') ?>">Coleção</a></li>
                    <li><a href="https://www.instagram.com/usetrechos/" target="_blank" rel="noopener noreferrer">Instagram</a></li>
                    <li><a href="<?= site_url('carrinho') ?>">Carrinho (<?= $cartCount ?>)</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="conteudo-site">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="footer-editorial">
        <div class="footer-grid">
            <div class="footer-brand">
                <span class="footer-eyebrow">EST. 2026 • STREET CULTURE</span>
                <h2>USETRECHOS</h2>
                <p class="footer-serif-quote">
                    Moda urbana rústica e elegante para quem transforma estilo em identidade.
                </p>
            </div>

            <div class="footer-col">
                <h3>Navegação</h3>
                <a href="<?= site_url('/') ?>">Home</a>
                <a href="<?= site_url('produtos') ?>">Produtos</a>
                <a href="<?= site_url('carrinho') ?>">Carrinho (<?= $cartCount ?>)</a>
            </div>

            <div class="footer-col">
                <h3>Curadoria</h3>
                <a href="<?= site_url('produtos') ?>">Nova Coleção</a>
                <a href="<?= site_url('produtos') ?>">Peças em Alta</a>
                <a href="<?= site_url('checkout') ?>">Finalizar Pedido</a>
            </div>

            <div class="footer-col">
                <h3>Social</h3>
                <a href="https://www.instagram.com/usetrechos/" target="_blank" rel="noopener noreferrer">Instagram</a>
                <a href="<?= site_url('produtos') ?>">Lookbook</a>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> USETRECHOS — TODOS OS DIREITOS RESERVADOS.</span>
            <span>FEITO COM IDENTIDADE • RÚSTICO &amp; ELEGANTE</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
