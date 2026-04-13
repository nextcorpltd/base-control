<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backend - CMS Base</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { margin: 0; font-family: 'Inter', sans-serif; background: #0f172a; color: #cbd5e1; display: flex; height: 100vh; overflow: hidden;}
        aside { width: 260px; background: #111827; border-right: 1px solid rgba(255,255,255,0.05); display: flex; flex-direction: column; }
        .brand { padding: 1.5rem; font-size: 1.25rem; font-weight: 700; color: #f8fafc; border-bottom: 1px solid rgba(255,255,255,0.05); letter-spacing: -0.5px; }
        .brand span { color: #38bdf8; }
        
        nav { flex: 1; padding: 1.5rem 0; display: flex; flex-direction: column; gap: 0.3rem; }
        nav a { color: #94a3b8; text-decoration: none; padding: 0.75rem 1.75rem; font-weight: 500; font-size: 0.95rem; transition: all 0.2s; border-left: 3px solid transparent;}
        nav a:hover, nav a.active { color: #f8fafc; background: rgba(56, 189, 248, 0.05); border-left-color: #38bdf8; }
        
        .logout { padding: 1.5rem; border-top: 1px solid rgba(255,255,255,0.05); }
        .logout a { display: inline-block; color: #fca5a5; text-decoration: none; font-weight: 500; font-size: 0.9rem; transition: color 0.2s; padding: 0.4rem 0;}
        .logout a:hover { color: #ef4444; }
        
        main { flex: 1; overflow-y: auto; background: #0f172a; position: relative; }
        .topbar { background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255,255,255,0.05); padding: 1rem 2.5rem; position: sticky; top: 0; z-index: 10; display: flex; justify-content: flex-end; align-items: center;}
        .user-pill { background: rgba(56, 189, 248, 0.1); color: #38bdf8; padding: 0.4rem 1.2rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; border: 1px solid rgba(56, 189, 248, 0.2);}
        .content { padding: 2.5rem; max-width: 1200px; margin: 0 auto; }
    </style>
</head>
<body>
    <aside>
        <div class="brand">Base<span>CMS</span></div>
        <nav>
            <a href="/admin" <?= $_SERVER['REQUEST_URI'] === '/admin' ? 'class="active"' : '' ?>>Painel Central</a>
            <a href="/admin/menus" <?= strpos($_SERVER['REQUEST_URI'], '/admin/menus') !== false ? 'class="active"' : '' ?>>Construtor Navbar</a>
            <a href="/admin/pages" <?= strpos($_SERVER['REQUEST_URI'], '/admin/pages') !== false ? 'class="active"' : '' ?>>Gestor de Páginas</a>
            <a href="/admin/posts" <?= strpos($_SERVER['REQUEST_URI'], '/admin/posts') !== false ? 'class="active"' : '' ?>>Módulo de Blog</a>
            <a href="/admin/media" <?= strpos($_SERVER['REQUEST_URI'], '/admin/media') !== false ? 'class="active"' : '' ?>>File Explorer (Media)</a>
            <a href="/admin/seo" <?= strpos($_SERVER['REQUEST_URI'], '/admin/seo') !== false ? 'class="active"' : '' ?>>SEO Globals Tracker</a>
        </nav>
        <div class="logout">
            <a href="/admin/logout">&larr; Desconectar</a>
        </div>
    </aside>
    <main>
        <div class="topbar">
            <div class="user-pill">Administração Ativa</div>
        </div>
        <div class="content">
            <?= $content ?>
        </div>
    </main>
</body>
</html>
