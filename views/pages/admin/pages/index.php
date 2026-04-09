<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="color: #f8fafc; font-size: 1.8rem; margin: 0; font-weight: 700; letter-spacing: -0.5px;">Bases de Dados: Páginas Frontais</h1>
    <a href="/admin/pages/create" style="background: #38bdf8; color: #0f172a; text-decoration: none; padding: 0.6rem 1.4rem; border-radius: 6px; font-weight: 700; font-size: 0.9rem; transition: opacity 0.2s; box-shadow: 0px 5px 15px rgba(56, 189, 248, 0.2);">+ Novo Documento HTML</a>
</div>

<div style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); background: rgba(15, 23, 42, 0.6);">
                <th style="padding: 1.25rem 1.5rem; font-size: 0.8rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">ID Central</th>
                <th style="padding: 1.25rem 1.5rem; font-size: 0.8rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Manchete</th>
                <th style="padding: 1.25rem 1.5rem; font-size: 0.8rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Link de Acesso Global (Slug)</th>
                <th style="padding: 1.25rem 1.5rem; font-size: 0.8rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; text-align: right;">Opções Executáveis</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($pages as $page): ?>
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02); transition: background 0.2s;" onmouseover="this.style.background='rgba(56, 189, 248, 0.03)'" onmouseout="this.style.background='transparent'">
                <td style="padding: 1.25rem 1.5rem; color: #64748b; font-weight: 500; font-family: monospace;">#<?= $page['id'] ?></td>
                <td style="padding: 1.25rem 1.5rem; color: #f8fafc; font-weight: 600;"><?= htmlspecialchars($page['title']) ?></td>
                <td style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.95rem; font-family: monospace;">/<?= htmlspecialchars($page['slug']) ?></td>
                <td style="padding: 1.25rem 1.5rem; text-align: right; font-size: 0.9rem;">
                    <a href="/admin/pages/edit/<?= $page['id'] ?>" style="color: #38bdf8; background: rgba(56, 189, 248, 0.1); padding: 0.4rem 0.8rem; border-radius: 6px; text-decoration: none; margin-right: 0.5rem; font-weight: 600;">Abrir</a>
                    <a href="/admin/pages/delete/<?= $page['id'] ?>" onclick="return confirm('Deseja destruir instantâneamente este registo local da BD (+ Frontend Link)?')" style="color: #fca5a5; background: rgba(248, 113, 113, 0.1); padding: 0.4rem 0.8rem; border-radius: 6px; text-decoration: none; font-weight: 600;">Destruir</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($pages)): ?>
            <tr>
                <td colspan="4" style="padding: 3rem; text-align: center; color: #64748b;">Nenhuma página anexada. A base de dados principal encontra-se vazia na tabela de pages!</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
