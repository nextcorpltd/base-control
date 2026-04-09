<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Page;
use App\Models\SeoSetting;

class HomeController
{
    public function index(): void
    {
        // Puxa a página "home" do banco
        $page = Page::findBySlug('home');
        
        if (!$page) {
            http_response_code(404);
            echo "Página não encontrada no Banco de Dados. Rode o script de migração!";
            return;
        }

        // Configurando tags de SEO pelo Banco de Dados
        View::setTitle($page['title']);
        View::setMetaDescription($page['meta_description']);
        
        // Puxando Mock de um pixel do Banco
        $fbPixel = SeoSetting::get('facebook_pixel');
        if ($fbPixel) {
            View::addPixelScript($fbPixel);
        }

        // Renderiza a view page 'home' enviando os dados
        View::render('home', [
            'heading' => 'Título retirado do BD: ' . $page['title'],
            'message' => 'Conteúdo HMTL da DB:',
            'db_content' => $page['content']
        ]);
    }

    public function test(string $name): void
    {
        echo "<h1 style='font-family: sans-serif'>Teste de Rota Dinâmica</h1>";
        echo "<p style='font-family: sans-serif'>Olá, <strong>" . htmlspecialchars($name) . "</strong>! O parâmetro da URL foi mapeado e capturado com sucesso.</p>";
    }
}
