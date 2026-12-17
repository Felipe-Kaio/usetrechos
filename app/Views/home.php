<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HERO EDITORIAL (Inspirado em THE NEW ERA + GAZU) -->
<section class="hero-editorial">
    <div class="hero-corner hero-tl">
        <span>EDIÇÃO LIMITADA</span>
        <span>RÚSTICO &amp; URBANO</span>
    </div>
    <div class="hero-corner hero-tr">
        <span>COLEÇÃO 2026</span>
        <span>DROP 01</span>
    </div>

    <div class="hero-center-stage">
        <div class="hero-ornament" aria-hidden="true">✦ ✦ ✦</div>
        <h1 class="hero-wordmark">USETRECHOS</h1>
        <p class="hero-serif-sub">
            Um novo capítulo de essenciais elevados, textura rústica e silhuetas marcantes.
        </p>

        <div class="hero-lookbook-wrap">
            <div class="hero-side-note hero-side-left">
                <span class="micro-rule"></span>
                <p>MODA QUE SE MOVE<br>COM A SUA ESSÊNCIA.</p>
            </div>

            <div class="hero-visual-frame">
                <img src="<?= base_url('assets/img/colecao_raiz.jpg') ?>" alt="Coleção Raiz Usetrechos">
            </div>

            <div class="hero-side-note hero-side-right">
                <span class="micro-rule"></span>
                <p>NOVA COLEÇÃO<br>2026</p>
            </div>
        </div>

        <div class="hero-cta-row">
            <a href="<?= site_url('produtos') ?>" class="btn-editorial-dark">
                Comprar Agora
            </a>
            <a href="<?= site_url('produtos') ?>" class="btn-editorial-outline">
                Explorar Coleção
            </a>
        </div>
    </div>

    <div class="hero-corner hero-bl">
        <span>NUNCA BÁSICO</span>
    </div>
    <div class="hero-corner hero-br">
        <span>VER LOOKBOOK ↓</span>
    </div>
</section>

<!-- FAIXA ESCURA EDITORIAL (Inspirada na barra preta de categorias da foto 2) -->
<section class="editorial-dark-strip">
    <div class="strip-container">
        <a href="<?= site_url('produtos') ?>" class="strip-card">
            <div class="strip-thumb">
                <img src="<?= base_url('assets/img/colecao_copa.jpg') ?>" alt="Coleção Copa Usetrechos">
            </div>
            <div class="strip-info">
                <h3>COLEÇÃO COPA</h3>
                <p>Estampas autorais em algodão encorpado para vestir atitude.</p>
                <span class="strip-link">VER PEÇAS &rarr;</span>
            </div>
        </a>

        <a href="<?= site_url('produtos') ?>" class="strip-card">
            <div class="strip-thumb">
                <img src="<?= base_url('assets/img/simplicidade_postura.jpg') ?>" alt="Essenciais Usetrechos">
            </div>
            <div class="strip-info">
                <h3>ESSENCIAIS</h3>
                <p>Simplicidade com postura, caimento firme e estética atemporal.</p>
                <span class="strip-link">VER ESSENCIAIS &rarr;</span>
            </div>
        </a>

        <a href="<?= site_url('produtos') ?>" class="strip-card">
            <div class="strip-thumb">
                <img src="<?= base_url('assets/img/casual_elegante.jpg') ?>" alt="Casual e Elegante Usetrechos">
            </div>
            <div class="strip-info">
                <h3>CASUAL &amp; ELEGANTE</h3>
                <p>Peças versáteis que unem rua, conforto e elegância sóbria.</p>
                <span class="strip-link">EXPLORAR TUDO &rarr;</span>
            </div>
        </a>
    </div>
</section>

<!-- SEÇÃO SPLIT (Inspirada em NEW SEASON / NEW VIBES) -->
<section class="split-season">
    <div class="split-text-col">
        <span class="section-eyebrow">NOVA TEMPORADA</span>
        <h2>VISTA<br>AUTENTICIDADE</h2>
        <p class="split-serif">
            Modelagens autorais, tecidos de gramatura nobre e acabamento minimalista para vestir identidade com sobriedade.
        </p>
        <a href="<?= site_url('produtos') ?>" class="btn-editorial-dark">
            Explorar Coleção
        </a>
    </div>

    <div class="split-media-col">
        <img src="<?= base_url('assets/img/vista_autenticidade.jpg') ?>" alt="Vista Autenticidade Use Trechos">
    </div>
</section>

<!-- BARRA DE PILARES / CONFIANÇA (4 colunas com ícones finos) -->
<section class="pillars-strip">
    <div class="pillars-grid">
        <div class="pillar-item">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                <path d="M1 3h15v13H1zM16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
            </svg>
            <div>
                <h4>ENVIO RÁPIDO</h4>
                <p>Entrega ágil e segura para todo o Brasil.</p>
            </div>
        </div>

        <div class="pillar-item">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>
            </svg>
            <div>
                <h4>TROCA FACILITADA</h4>
                <p>Até 15 dias para troca sem complicação.</p>
            </div>
        </div>

        <div class="pillar-item">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                <circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
            </svg>
            <div>
                <h4>QUALIDADE GARANTIDA</h4>
                <p>Tecidos selecionados e costura reforçada.</p>
            </div>
        </div>

        <div class="pillar-item">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                <rect x="3" y="11" width="18" height="11" rx="1"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <div>
                <h4>COMPRA SEGURA</h4>
                <p>Ambiente protegido e curadoria oficial.</p>
            </div>
        </div>
    </div>
</section>

<!-- PRODUTOS EM ALTA (Inspirado em BEST OF GAZU) -->
<section class="editorial-showcase" id="pecas">
    <div class="showcase-header">
        <div>
            <span class="section-eyebrow">CURADORIA</span>
            <h2>DESTAQUES USETRECHOS</h2>
        </div>
        <a href="<?= site_url('produtos') ?>" class="showcase-view-all">
            VER TUDO &rarr;
        </a>
    </div>

    <div class="showcase-grid">
        <?php foreach ($produtos as $produto): ?>
            <article class="editorial-card">
                <a href="<?= site_url('produto/' . (int) $produto['id']) ?>" class="editorial-card-media">
                    <img src="<?= base_url('assets/img/' . $produto['imagem']) ?>" alt="<?= esc($produto['nome']) ?>">
                    <span class="card-badge">DROP 2026</span>
                </a>

                <div class="editorial-card-body">
                    <div class="card-meta-row">
                        <h3><?= esc($produto['nome']) ?></h3>
                        <?php if (isset($produto['preco'])): ?>
                            <span class="card-price">
                                R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <a href="<?= site_url('produto/' . (int) $produto['id']) ?>" class="card-action-link">
                        Ver Detalhes &rarr;
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- LOOKBOOK INSTAGRAM -->
<section class="lookbook-instagram">
    <div class="showcase-header">
        <div>
            <span class="section-eyebrow">EDITORIAL • @USETRECHOS</span>
            <h2>LOOKBOOK RAIZ</h2>
        </div>
        <a href="https://www.instagram.com/usetrechos/" target="_blank" rel="noopener noreferrer" class="showcase-view-all">
            SEGUIR NO INSTAGRAM &rarr;
        </a>
    </div>

    <div class="lookbook-grid">
        <figure class="lookbook-item">
            <img src="<?= base_url('assets/img/colecao_raiz.jpg') ?>" alt="Coleção Raiz Usetrechos">
            <figcaption>01 / COLEÇÃO RAIZ</figcaption>
        </figure>
        <figure class="lookbook-item">
            <img src="<?= base_url('assets/img/simplicidade_postura.jpg') ?>" alt="Simplicidade com Postura">
            <figcaption>02 / SIMPLICIDADE COM POSTURA</figcaption>
        </figure>
        <figure class="lookbook-item">
            <img src="<?= base_url('assets/img/casual_elegante.jpg') ?>" alt="Casual e Elegante">
            <figcaption>03 / CASUAL &amp; ELEGANTE</figcaption>
        </figure>
        <figure class="lookbook-item">
            <img src="<?= base_url('assets/img/colecao_copa.jpg') ?>" alt="Coleção Copa">
            <figcaption>04 / COLEÇÃO COPA</figcaption>
        </figure>
    </div>
</section>

<!-- BANNER FINAL -->
<section class="banner-final-editorial">
    <div class="banner-final-content">
        <span class="footer-eyebrow">STREET CULTURE • RÚSTICO &amp; ELEGANTE</span>
        <h2>USE TRECHOS</h2>
        <p>
            Minimalismo, autenticidade e atitude em cada costura.
        </p>
        <a href="<?= site_url('produtos') ?>" class="btn-editorial-light">
            Explorar Catálogo Completo
        </a>
    </div>
</section>

<?= $this->endSection() ?>
