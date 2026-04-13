<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="color: #f8fafc; font-size: 1.8rem; margin: 0; font-weight: 700; letter-spacing: -0.5px;">Gestor do Menu Principal (Navbar)</h1>
    <a href="/admin/menus/create" style="background: #38bdf8; color: #0f172a; text-decoration: none; padding: 0.6rem 1.4rem; border-radius: 6px; font-weight: 700; font-size: 0.9rem; transition: opacity 0.2s; box-shadow: 0px 5px 15px rgba(56, 189, 248, 0.2);">+ Adicionar Link</a>
</div>

<div style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); background: rgba(15, 23, 42, 0.6);">
                <th style="padding: 1.25rem 1.5rem; font-size: 0.8rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; width: 80px;">Ordem</th>
                <th style="padding: 1.25rem 1.5rem; font-size: 0.8rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Apresentação Ocular (Label)</th>
                <th style="padding: 1.25rem 1.5rem; font-size: 0.8rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Destino (URL)</th>
                <th style="padding: 1.25rem 1.5rem; font-size: 0.8rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; text-align: right;">Gatilhos</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($menus as $m): ?>
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02); transition: background 0.2s;" onmouseover="this.style.background='rgba(56, 189, 248, 0.03)'" onmouseout="this.style.background='transparent'">
                <td style="padding: 1.25rem 1.5rem; color: #f8fafc; font-weight: 800; font-family: monospace; text-align: center;"><?= $m['sort_order'] ?></td>
                <td style="padding: 1.25rem 1.5rem; color: #f8fafc; font-weight: 600;"><?= htmlspecialchars($m['name']) ?></td>
                <td style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.95rem; font-family: monospace;"><?= htmlspecialchars($m['url']) ?></td>
                <td style="padding: 1.25rem 1.5rem; text-align: right; font-size: 0.9rem;">
                    <a href="/admin/menus/edit/<?= $m['id'] ?>" style="color: #38bdf8; background: rgba(56, 189, 248, 0.1); padding: 0.4rem 0.8rem; border-radius: 6px; text-decoration: none; margin-right: 0.5rem; font-weight: 600;">Modificar</a>
                    <a href="/admin/menus/delete/<?= $m['id'] ?>" onclick="return confirm('Deseja retirar este item da Web Pública?')" style="color: #fca5a5; background: rgba(248, 113, 113, 0.1); padding: 0.4rem 0.8rem; border-radius: 6px; text-decoration: none; font-weight: 600;">Destruir</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($menus)): ?>
            <tr>
                <td colspan="4" style="padding: 3rem; text-align: center; color: #64748b;">Nenhum elemento no Navbar. Crie um para ver interações.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
