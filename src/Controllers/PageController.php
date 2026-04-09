<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Page;
use App\Models\SeoSetting;

class PageController
{
    /**
     * Tenta encontrar pelo Parametro extraído do URL e cospe para a interface.
     */
    public function show(string $slug): void
    {
        $page = Page::findBySlug($slug);

        // Dispara Erro Amigável Custom se Não encontrar URL na BD
        if (!$page) {
            http_response_code(404);
            View::setTitle("Página não Encontrada");
            View::render('404', ['slug' => $slug]);
            return;
        }

        /**
         * SEO Configs: 
         * Alavancando a fundação para títulos e pixel global.
         */
        View::setTitle($page['title']);
        if (!empty($page['meta_description'])) {
            View::setMetaDescription($page['meta_description']);
        }
        
        $fbPixel = SeoSetting::get('facebook_pixel');
        if ($fbPixel) {
            View::addPixelScript($fbPixel);
        }

        // Renderiza no layout padrão (main.php implicito na class core View) 
        View::render('page', [
            'content_html' => $page['content']
        ]);
    }
}
