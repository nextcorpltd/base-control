<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Renderizador SEO dinâmico -->
    <?= \App\Core\View::renderSeoHead() ?>

    <!-- Renderizador Pixel dinâmico -->
    <?= \App\Core\View::renderPixels() ?>

    <style>
        /* Estilos básicos inline apenas para testar sem arquivos CSS externos no momento */
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; color: #333; margin: 0; padding: 0; }
        header { background: #2c3e50; color: #ecf0f1; padding: 1rem 0; text-align: center; }
        main { max-width: 800px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        footer { text-align: center; padding: 1rem; color: #7f8c8d; font-size: 0.9rem; margin-top: 2rem;}
    </style>
</head>
<body>

    <header>
        <h1>Meu CMS Moderno</h1>
    </header>

    <main>
        <!-- Variável $content é injetada automaticamente pela Classe View -->
        <?= $content ?>
    </main>

    <footer>
        &copy; <?= date('Y') ?> - Feito com arquitetura sob medida.
    </footer>

</body>
</html>
