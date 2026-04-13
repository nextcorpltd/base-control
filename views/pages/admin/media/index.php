<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="color: #f8fafc; font-size: 1.8rem; margin: 0; font-weight: 700; letter-spacing: -0.5px;">Cofre de Activos Gráficos (Base Local)</h1>
</div>

<form action="/admin/media/upload" method="POST" enctype="multipart/form-data" style="margin-bottom: 3rem; background: rgba(30, 41, 59, 0.4); border: 2px dashed rgba(255,255,255,0.1); padding: 3rem; border-radius: 12px; text-align: center; transition: border-color 0.2s;" onmouseover="this.style.borderColor='#38bdf8'" onmouseout="this.style.borderColor='rgba(255,255,255,0.1)'">
    
    <label for="media_file" style="cursor: pointer; display: block;">
        <span style="display: block; font-size: 3rem; margin-bottom: 1rem;">📁</span>
        <span style="font-weight: 600; color: #f8fafc; font-size: 1.1rem; display: block; margin-bottom: 0.5rem;">Arraste aqui a Imagem ou Clique no Quadro</span>
        <span style="color: #94a3b8; font-size: 0.9rem;">Formatos Blindados: JPG, PNG, WEBP, GIF, SVG</span>
    </label>
    
    <!-- Esconder o feio input natural do Sistema Operativo, ativando pelo clique na Label acima -->
    <input type="file" name="media_file" id="media_file" required accept="image/*" style="display: none;" onchange="this.form.submit()">
    
</form>

<h2 style="font-size: 1.2rem; color: #e2e8f0; margin-bottom: 1.5rem; font-weight: 600;">Biblioteca de Imagens Anexadas</h2>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.5rem;">
    <?php foreach($files as $f): ?>
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; overflow: hidden; position: relative; group;">
            
            <!-- Link Direto de Exibição -->
            <div style="height: 180px; background: #0f172a; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 1rem;">
                <img src="<?= $f['url'] ?>" style="max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 6px;">
            </div>
            
            <div style="padding: 1rem; border-top: 1px solid rgba(255,255,255,0.05);">
                <p style="color: #f8fafc; font-size: 0.85rem; font-family: monospace; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 0.5rem;" title="<?= htmlspecialchars($f['name']) ?>">
                    <?= htmlspecialchars($f['name']) ?>
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;"><?= $f['size'] ?></span>
                    <a href="/admin/media/delete/<?= $f['name'] ?>" onclick="return confirm('ATENÇÃO: Interação nativa ao disco regida por Permissões Finais. Destruir permanentemente?')" style="color: #fca5a5; font-size: 0.8rem; font-weight: 600; text-decoration: none; background: rgba(248, 113, 113, 0.1); padding: 0.2rem 0.6rem; border-radius: 4px;">Eliminar</a>
                </div>
            </div>

            <!-- Snippet Auto-Copy Box (Micro Interação super útil para administradores copiarem e colarem em Pages) -->
            <div style="padding: 0.8rem; background: rgba(0,0,0,0.3); border-top: 1px solid rgba(255,255,255,0.02);">
                 <input type="text" value='&lt;img src="<?= $f['url'] ?>" /&gt;' onclick="this.select(); document.execCommand('copy'); alert('Copiado para injetar no Blog/Page!');" readonly style="width: 100%; box-sizing: border-box; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #38bdf8; font-family: monospace; font-size: 0.75rem; padding: 0.5rem; border-radius: 4px; cursor: pointer; text-align: center;">
            </div>
        </div>
    <?php endforeach; ?>
    
    <?php if(empty($files)): ?>
        <div style="grid-column: 1 / -1; padding: 3rem; text-align: center; color: #64748b; font-size: 0.95rem; background: rgba(15, 23, 42, 0.4); border-radius: 12px; border: 1px dashed rgba(255,255,255,0.1);">
            Não há ficheiros físicos alojados na sua partição C:\ local da aplicação base.
        </div>
    <?php endif; ?>
</div>
