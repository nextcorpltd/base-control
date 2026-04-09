<?php

namespace App\Core;

class View
{
    private static string $title = 'Site CMS';
    private static string $metaDescription = '';
    private static array $pixelScripts = [];
    private static array $ogTags = [];

    public static function setTitle(string $title): void
    {
        self::$title = $title;
    }

    public static function setMetaDescription(string $description): void
    {
        self::$metaDescription = $description;
    }

    public static function addPixelScript(string $script): void
    {
        self::$pixelScripts[] = $script;
    }

    public static function setOgTags(array $tags): void
    {
        self::$ogTags = $tags;
    }

    /**
     * Renderiza o cabeçalho SEO com base nos dados setados
     */
    public static function renderSeoHead(): string
    {
        $html = "<title>" . htmlspecialchars(self::$title) . "</title>\n";
        
        if (!empty(self::$metaDescription)) {
            $html .= '<meta name="description" content="' . htmlspecialchars(self::$metaDescription) . '">' . "\n";
        }
        
        foreach (self::$ogTags as $property => $content) {
            $html .= '<meta property="' . htmlspecialchars($property) . '" content="' . htmlspecialchars($content) . '">' . "\n";
        }
        
        return $html;
    }

    /**
     * Renderiza as tags de píxel (Analytics, Facebook, etc)
     */
    public static function renderPixels(): string
    {
        return implode("\n", self::$pixelScripts);
    }

    /**
     * Renderiza a View.
     * Pode usar um sistema de layout.
     */
    public static function render(string $view, array $params = [], string $layout = 'main'): void
    {
        // 1. Extrai variavéis para dentro do escopo
        extract($params);
        
        // 2. Renderiza a view page guardando no output buffer
        $viewFile = __DIR__ . "/../../views/pages/{$view}.php";
        if (file_exists($viewFile)) {
            ob_start();
            require $viewFile;
            $content = ob_get_clean();
        } else {
            $content = "Página não encontrada no diretório: {$viewFile}";
        }
        
        // 3. Renderiza o layout injetando variáveis de SEO e View Content
        $layoutFile = __DIR__ . "/../../views/layouts/{$layout}.php";
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            // Se não houver layout apenas cospe o conteúdo bruto
            echo $content;
        }
    }
}
