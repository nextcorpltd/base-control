<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
    <h1 style="color: #f8fafc; font-size: 1.8rem; margin: 0; font-weight: 700; letter-spacing: -0.5px;">
        <?= empty($page) ? "Criar Bloco Novo de Raiz" : "Sobrescrição de Código Limpo" ?>
    </h1>
    <a href="/admin/pages" style="background: rgba(255,255,255,0.05); color: #cbd5e1; padding: 0.4rem 1.2rem; border-radius: 999px; text-decoration: none; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">
        &larr; Abortar e Voltar à Lista Global
    </a>
</div>

<form action="<?= empty($page) ? '/admin/pages/create' : '/admin/pages/edit/' . $page['id'] ?>" method="POST" style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); padding: 2.5rem; border-radius: 12px; display: flex; flex-direction: column; gap: 1.8rem; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);">
    
    <div>
        <label for="title" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Título Público do Artigo</label>
        <input type="text" name="title" id="title" required value="<?= htmlspecialchars($page['title'] ?? '') ?>"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.08); color: #f8fafc; padding: 1rem; border-radius: 8px; font-family: inherit; font-size: 1rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'">
    </div>
    
    <div>
        <label for="slug" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Identidade Universal Automática ou Personalizada (Slug URI)</label>
        <span style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.8rem; display: block;">Evite caracteres especiais além de hiféns. Se quiser ser alcançado em *basecontrol.test/contacto*, escreva "contacto".</span>
        <input type="text" name="slug" id="slug" required value="<?= htmlspecialchars($page['slug'] ?? '') ?>"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.08); color: #f8fafc; padding: 1rem; border-radius: 8px; font-family: monospace; font-size: 1rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'">
    </div>
    
    <div>
        <label for="meta_description" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Meta Descrição Invisivel Global (Algoritmo SEO e Social)</label>
        <input type="text" name="meta_description" id="meta_description" value="<?= htmlspecialchars($page['meta_description'] ?? '') ?>"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.08); color: #f8fafc; padding: 1rem; border-radius: 8px; font-family: inherit; font-size: 1rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'">
    </div>

    <div>
        <label for="custom_view" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Template Personalizado (Opcional)</label>
        <span style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.8rem; display: block;">Se escrever <strong>contacto</strong> usará o ficheiro fisico basecontrol/views/pages/<strong>contacto</strong>.php em vez do universal! Se deixar em branco, usará a Universal.</span>
        <input type="text" name="custom_view" id="custom_view" value="<?= htmlspecialchars($page['custom_view'] ?? '') ?>"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.08); color: #f8fafc; padding: 1rem; border-radius: 8px; font-family: inherit; font-size: 1rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'">
    </div>
    
    <div>
        <label for="content" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Markup Físico da Arquitetura Visual</label>
        <textarea name="content" id="content" class="rich-editor" rows="15" spellcheck="false"
                  style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(255,255,255,0.08); color: #a5b4fc; padding: 1.2rem; border-radius: 8px; font-family: monospace; font-size: 0.95rem; outline: none; transition: border-color 0.2s; resize: vertical; line-height: 1.6;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'"><?= htmlspecialchars($page['content'] ?? '') ?></textarea>
    </div>
    
    <div style="margin-top: 1rem; padding-top: 1.5rem; display: flex; justify-content: flex-end;">
         <button type="submit" style="background: #38bdf8; color: #0f172a; border: none; padding: 1rem 2.5rem; border-radius: 8px; font-weight: 700; font-family: inherit; font-size: 1rem; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0px 5px 15px rgba(56, 189, 248, 0.2);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            <?= empty($page) ? "Construir Link Live via SQL" : "Sobrescrever o SQL no Hard Drive Server!" ?>
         </button>
    </div>
</form>
