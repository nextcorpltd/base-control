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
    <!-- TinyMCE CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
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

    <!-- Custom Media File Picker Modal for TinyMCE -->
    <div id="media-modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center;">
        <div style="background: #0f172a; width: 80%; max-width: 900px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
            <div style="padding: 1rem 1.5rem; background: #1e293b; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; color: #f8fafc;">Selecionar Imagem da Biblioteca</h3>
                <button onclick="document.getElementById('media-modal').style.display='none'" style="background: none; border: none; color: #f87171; cursor: pointer; font-size: 1.5rem;">&times;</button>
            </div>
            <div id="media-modal-body" style="padding: 1.5rem; display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem; overflow-y: auto; max-height: 60vh;">
                <!-- Carregado via JS -->
            </div>
        </div>
    </div>

    <script>
        // Callback helper for TinyMCE
        let currentTinyCallback;

        tinymce.init({
            selector: '.rich-editor',
            plugins: 'image link media autolink lists table code preview searchreplace',
            toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link image media | code preview',
            skin: 'oxide-dark',
            content_css: 'dark',
            height: 500,
            file_picker_types: 'image',
            file_picker_callback: function(callback, value, meta) {
                if(meta.filetype === 'image') {
                    // Armazena a callback para devolver a URL da img quando escolhida
                    currentTinyCallback = callback;
                    
                    const modal = document.getElementById('media-modal');
                    const body = document.getElementById('media-modal-body');
                    body.innerHTML = '<span style="color:#FFF;">A carregar biblioteca...</span>';
                    modal.style.display = 'flex';
                    
                    fetch('/admin/media/api')
                        .then(res => res.json())
                        .then(data => {
                            if(data.data.length === 0){
                                body.innerHTML = '<span style="color:#94a3b8;">Nenhum ativo visual encontrado em disco.</span>';
                                return;
                            }
                            body.innerHTML = '';
                            data.data.forEach(img => {
                                let el = document.createElement('div');
                                el.style.border = "1px solid rgba(255,255,255,0.1)";
                                el.style.borderRadius = "8px";
                                el.style.overflow = "hidden";
                                el.style.cursor = "pointer";
                                el.style.height = "120px";
                                el.style.background = "#1e293b";
                                el.innerHTML = `<img src="${img.url}" style="width:100%;height:100%;object-fit:contain;pointer-events:none;" />`;
                                
                                el.onclick = function() {
                                    currentTinyCallback(img.url, {alt: img.name});
                                    modal.style.display = 'none';
                                };
                                body.appendChild(el);
                            });
                        })
                        .catch(err => {
                            body.innerHTML = '<span style="color:#ef4444;">Erro ao aceder à rede.</span>';
                        });
                }
            }
        });
    </script>
</body>
</html>
