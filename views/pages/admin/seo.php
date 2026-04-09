<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
    <h1 style="color: #f8fafc; font-size: 1.8rem; margin: 0; font-weight: 700; letter-spacing: -0.5px;">Estatísticas e Injectores SEO</h1>
</div>

<p style="color: #94a3b8; font-size: 1rem; margin-bottom: 2.5rem; max-width: 800px; line-height: 1.5;">Aqui pode injetar marcações essenciais de performance e tracking que ficarão embutidas nas cabeças interativas do frontend de todo o seu Custom CMS, sem voltar a bater com a cabeça no código-fonte nem em migrações manuais de base de dados.</p>

<form action="/admin/seo" method="POST" style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); padding: 2.5rem; border-radius: 12px; display: flex; flex-direction: column; gap: 1.8rem; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);">
    
    <div>
        <label for="facebook_pixel" style="display: block; font-size: 0.95rem; font-weight: 600; color: #f8fafc; margin-bottom: 0.6rem;">Código Injector do Facebook Meta Pixel (ou Analytics global de tags script)</label>
        <span style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.8rem; display: block;">Cole aqui toda a marcação limpa de script enviada pelas redes sociais para a leitura dos seus funis de marketing. Ela reproduzir-se-á do lado público de forma totalmente invisível.</span>
        
        <textarea name="facebook_pixel" id="facebook_pixel" rows="12" spellcheck="false"
                  style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(255,255,255,0.08); color: #a5b4fc; padding: 1.2rem; border-radius: 8px; font-family: monospace; font-size: 0.95rem; outline: none; transition: border-color 0.2s; resize: vertical; line-height: 1.6;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.08)'"><?= htmlspecialchars($facebook_pixel ?? '') ?></textarea>
    </div>
    
    <div style="margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 1.5rem; display: flex; justify-content: flex-end;">
         <button type="submit" style="background: #38bdf8; color: #0f172a; border: none; padding: 1rem 2.5rem; border-radius: 8px; font-weight: 700; font-family: inherit; font-size: 1rem; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0px 5px 15px rgba(56, 189, 248, 0.2);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            Salvar Parâmetros Globais
         </button>
    </div>
</form>
