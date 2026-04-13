<?php $publishedTime = !empty($post['published_at']) ? date('Y-m-d\TH:i', strtotime($post['published_at'])) : ''; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
    <h1 style="color: #f8fafc; font-size: 1.8rem; margin: 0; font-weight: 700; letter-spacing: -0.5px;">
        <?= empty($post) ? "Arquitetar Notícia" : "Alteração Editorial" ?>
    </h1>
    <a href="/admin/posts" style="background: rgba(255,255,255,0.05); color: #cbd5e1; padding: 0.4rem 1.2rem; border-radius: 999px; text-decoration: none; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">
        &larr; Voltar
    </a>
</div>

<form action="<?= empty($post) ? '/admin/posts/create' : '/admin/posts/edit/' . $post['id'] ?>" method="POST" style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); padding: 2.5rem; border-radius: 12px; display: flex; flex-direction: column; gap: 1.8rem; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);">
    
    <div>
        <label for="title" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Título Editorial (Manchete principal)</label>
        <input type="text" name="title" id="title" required value="<?= htmlspecialchars($post['title'] ?? '') ?>"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.08); color: #f8fafc; padding: 1rem; border-radius: 8px; font-family: inherit; font-size: 1rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'">
    </div>
    
    <div>
        <label for="slug" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Identificador Limpo na Timeline (/blog...slug)</label>
        <span style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.8rem; display: block;">Evite caracteres especiais além de hiféns. Ex: `novo-foguetao-lancado`</span>
        <input type="text" name="slug" id="slug" required value="<?= htmlspecialchars($post['slug'] ?? '') ?>"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.08); color: #f8fafc; padding: 1rem; border-radius: 8px; font-family: monospace; font-size: 1rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'">
    </div>
    
    <div>
        <label for="published_at" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Agendamento ou Publicação Direta</label>
        <span style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.8rem; display: block;">Insira uma data para tornar este rascunho visível no FrontOffice (Ou agende no futuro).</span>
        <input type="datetime-local" name="published_at" id="published_at" value="<?= $publishedTime ?>"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.08); color: #f8fafc; padding: 1rem; border-radius: 8px; font-family: inherit; font-size: 1rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'">
    </div>
    
    <div>
        <label for="content" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Corpo do Artigo (Markup Raw)</label>
        <span style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.8rem; display: block;">Sejá livre. Suporta `<h1>` Tags ou o Injetor de Biblioteca `img src=url` que estamos a desenvolver!</span>
        <textarea name="content" id="content" class="rich-editor" rows="18" spellcheck="false"
                  style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(255,255,255,0.08); color: #a5b4fc; padding: 1.2rem; border-radius: 8px; font-family: monospace; font-size: 0.95rem; outline: none; transition: border-color 0.2s; resize: vertical; line-height: 1.6;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'"><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
    </div>
    
    <div style="margin-top: 1rem; padding-top: 1.5rem; display: flex; justify-content: flex-end;">
         <button type="submit" style="background: #38bdf8; color: #0f172a; border: none; padding: 1rem 2.5rem; border-radius: 8px; font-weight: 700; font-family: inherit; font-size: 1rem; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0px 5px 15px rgba(56, 189, 248, 0.2);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            Salvar Operação e Regressar
         </button>
    </div>
</form>
