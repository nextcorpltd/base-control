<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
    <h1 style="color: #f8fafc; font-size: 1.8rem; margin: 0; font-weight: 700; letter-spacing: -0.5px;">
        <?= empty($menu) ? "Adicionar Bloco de Texto ao Menu" : "Abertura de Registo de Menu" ?>
    </h1>
    <a href="/admin/menus" style="background: rgba(255,255,255,0.05); color: #cbd5e1; padding: 0.4rem 1.2rem; border-radius: 999px; text-decoration: none; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">
        &larr; Voltar à Tabela
    </a>
</div>

<form action="<?= empty($menu) ? '/admin/menus/create' : '/admin/menus/edit/' . $menu['id'] ?>" method="POST" style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); padding: 2.5rem; border-radius: 12px; display: flex; flex-direction: column; gap: 1.8rem; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);">
    
    <div>
        <label for="name" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Frase Transmitida ao Utilizador (Ex: "Fale Connosco")</label>
        <input type="text" name="name" id="name" required value="<?= htmlspecialchars($menu['name'] ?? '') ?>"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.08); color: #f8fafc; padding: 1rem; border-radius: 8px; font-family: inherit; font-size: 1rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'">
    </div>
    
    <div>
        <label for="url" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Destino URL (Slug / Absoluto)</label>
        <span style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.8rem; display: block;">Insira `https://...` para links externos, ou `/sobre-nos` para ligar as páginas criadas no CMS. O `/` é a sua home fixa.</span>
        <input type="text" name="url" id="url" required value="<?= htmlspecialchars($menu['url'] ?? '') ?>"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.08); color: #f8fafc; padding: 1rem; border-radius: 8px; font-family: monospace; font-size: 1rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'">
    </div>

    <div>
        <label for="sort_order" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Ordem na Extensão da Barra (Números ordinais) </label>
        <span style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.8rem; display: block;">Ex: "1", "2", "3". O sistema calcula do 0 para o infinito.</span>
        <input type="number" name="sort_order" id="sort_order" required value="<?= htmlspecialchars($menu['sort_order'] ?? '0') ?>"
               style="width: 100px; box-sizing: border-box; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.08); color: #f8fafc; padding: 1rem; border-radius: 8px; font-family: inherit; font-size: 1rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'">
    </div>
    
    <div style="margin-top: 1rem; padding-top: 1.5rem; display: flex; justify-content: flex-end;">
         <button type="submit" style="background: #38bdf8; color: #0f172a; border: none; padding: 1rem 2.5rem; border-radius: 8px; font-weight: 700; font-family: inherit; font-size: 1rem; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0px 5px 15px rgba(56, 189, 248, 0.2);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            <?= empty($menu) ? "Adicionar Menu Element" : "Re-Sincronizar Visual" ?>
         </button>
    </div>
</form>
