<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Usetrechos') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/global.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/header.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/footer.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/home.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/produtos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/carrinho.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/produto.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/checkout.css') ?>">

    <link rel="icon" href="<?= base_url('assets/img/logotrechos.png') ?>" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg fixed-top">
            <div class="container">
                <a class="logo" href="<?= site_url('/') ?>">
                    Usetrechos
                </a>
                <ul class="menu">
                    <li><a href="<?= site_url('/') ?>">Home</a></li>
                    <li><a href="<?= site_url('produtos') ?>">Produtos</a></li>
                    <li><a href="<?= site_url('carrinho') ?>">Carrinho</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="conteudo-site">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-logo">
                <h2>Usetrechos</h2>
                <p>
                    Moda urbana para quem transforma estilo em identidade.
                </p>
            </div>
            <div class="footer-links">
                <h3>Navegação</h3>
                <a href="<?= site_url('/') ?>">Home</a>
                <a href="<?= site_url('produtos') ?>">Produtos</a>
                <a href="<?= site_url('carrinho') ?>">Carrinho</a>
            </div>
            <div class="footer-social">
                <h3>Redes Sociais</h3>
                <a href="https://www.instagram.com/usetrechos/" target="_blank" rel="noopener noreferrer">Instagram</a>
                <a href="<?= site_url('produtos') ?>">Coleção</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>
                &copy; <?= date('Y') ?> Usetrechos - Todos os direitos reservados.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
