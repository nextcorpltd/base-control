<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Env;
use App\Core\Database;

// Carregar Variáveis de Ambiente
Env::load(__DIR__ . '/../.env');

try {
    $db = Database::getInstance();
    
    // Tabela de Páginas
    $db->exec("
        CREATE TABLE IF NOT EXISTS pages (
            id SERIAL PRIMARY KEY,
            slug VARCHAR(255) UNIQUE NOT NULL,
            title VARCHAR(255) NOT NULL,
            meta_description TEXT,
            content TEXT,
            custom_view VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // Adiciona a coluna para instalações existentes (protege dados antigos sem quebrar)
    try {
        $db->exec("ALTER TABLE pages ADD COLUMN custom_view VARCHAR(255) DEFAULT NULL;");
    } catch (Exception $e) { /* Coluna deve já existir */ }

    // Tabela Global de SEO (para pixels e scripts)
    $db->exec("
        CREATE TABLE IF NOT EXISTS seo_settings (
            id SERIAL PRIMARY KEY,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT
        );
    ");

    // Tabela de Menus Ativos
    $db->exec("
        CREATE TABLE IF NOT EXISTS menus (
            id SERIAL PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            url VARCHAR(255) NOT NULL,
            sort_order INT DEFAULT 0
        );
    ");

    // Tabela de Artigos do Blog (Posts)
    $db->exec("
        CREATE TABLE IF NOT EXISTS posts (
            id SERIAL PRIMARY KEY,
            slug VARCHAR(255) UNIQUE NOT NULL,
            title VARCHAR(255) NOT NULL,
            content TEXT,
            published_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // Inserir dados de exemplo (Mock) da Home
    $stmtPage = $db->prepare("
        INSERT INTO pages (slug, title, meta_description, content)
        VALUES (:slug, :title, :meta, :content)
        ON CONFLICT (slug) DO NOTHING;
    ");
    $stmtPage->execute([
        'slug' => 'home',
        'title' => 'Nossa Casa - Site CMS',
        'meta' => 'Bem-vindo ao nosso site construído com o novo motor PHP.',
        'content' => '<h1>Bem-vindos!</h1><p>Esta página vem do banco de dados PostgreSQL!</p>'
    ]);

    // Inserir Mock do Pixel
    $stmtSeo = $db->prepare("
        INSERT INTO seo_settings (setting_key, setting_value)
        VALUES (:key, :val)
        ON CONFLICT (setting_key) DO NOTHING;
    ");
    $stmtSeo->execute([
        'key' => 'facebook_pixel',
        'val' => '<script>console.log(\'Mock FB Pixel from DB\');</script>'
    ]);

    // Tabela de Usuários (Login do Admin)
    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id SERIAL PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ");

    $stmtUser = $db->prepare("
        INSERT INTO users (name, email, password)
        VALUES (:name, :email, :password)
        ON CONFLICT (email) DO NOTHING;
    ");
    $stmtUser->execute([
        'name' => 'Administrador',
        'email' => 'admin@email.com',
        'password' => password_hash('admin123', PASSWORD_DEFAULT)
    ]);

    echo "Migração rodou com sucesso! Tabelas 'pages', 'seo_settings' e 'users' prontas." . PHP_EOL;

} catch (Exception $e) {
    echo "Erro na migração: " . $e->getMessage() . PHP_EOL;
}
