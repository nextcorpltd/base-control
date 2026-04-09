<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Renderizador SEO Original da Classe View -->
    <?= \App\Core\View::renderSeoHead() ?>

    <!-- Fontes Premium Inter do Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Link Direto ao Motor de Estilização CMS -->
    <link rel="stylesheet" href="/css/style.css">

    <!-- Auto-Injetor de SEO e Pixels de Rastreamento (Guardados no Admin Panel) -->
    <?= \App\Core\View::renderPixels() ?>
</head>
<body>

    <header>
        <div class="header-container">
            <a href="/" class="logo">Base<span>CMS</span></a>
            <nav class="main-nav">
                <!-- Simulação de Menu para demonstrar navegabilidade interna de Páginas Criadas na BD -->
                <!-- As slugs "sobre-nos" ou "contactos" teriam de ser criadas fisicamente na Dashboard primeiro -->
                <a href="/">Início Real</a>
                <a href="/sobre-nos">Sobre Nós (Demo)</a>
                <a href="/contactos">Contactos</a>
                
                <?php if(isset($_SESSION) && isset($_SESSION['user_id'])): ?>
                    <a href="/admin" style="background: rgba(248, 113, 113, 0.1); color: #fca5a5; padding: 0.4rem 1rem; border-radius: 99px; margin-left:1rem;">Ir ao Dashboard &rarr;</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <!-- Buraco Dinâmico (Core Views Engine) -->
        <?= $content ?>
    </main>

    <footer>
        <div class="footer-container">
            <p>&copy; <?= date('Y') ?> Gerado num Custom CMS Rápido - PHP, MVC e PostgreSQL.</p>
        </div>
    </footer>

</body>
</html>
