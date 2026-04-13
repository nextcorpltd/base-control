<div style="max-width: 1000px; margin: 0 auto; padding: 2rem 0;">
    <h1 style="text-align: center; font-size: 3.5rem; margin-bottom: 4rem; color: #f8fafc; font-weight: 800; letter-spacing: -1.5px;">Últimas Novidades do Blog</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2rem;">
        <?php foreach($posts as $p): ?>
        <a href="/blog/<?= htmlspecialchars($p['slug']) ?>" style="display: block; background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; padding: 2rem; text-decoration: none; transition: transform 0.2s, background 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.background='rgba(30, 41, 59, 0.7)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04)';" onmouseout="this.style.transform='translateY(0)'; this.style.background='rgba(30, 41, 59, 0.4)'; this.style.boxShadow='none';">
            <span style="font-size: 0.85rem; color: #38bdf8; font-weight: 700; display: block; margin-bottom: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;"><?= date('d F Y', strtotime($p['published_at'])) ?></span>
            <h2 style="font-size: 1.5rem; color: #f8fafc; margin-bottom: 1rem; line-height: 1.3; font-weight: 700;"><?= htmlspecialchars($p['title']) ?></h2>
            <p style="color: #94a3b8; font-size: 1rem; margin: 0; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                <!-- Remove HTML Tags e limita o parágrafo de summary card limpo sem rebentar limites visuais -->
                <?= htmlspecialchars(strip_tags($p['content'])) ?>
            </p>
        </a>
        <?php endforeach; ?>
        
        <?php if(empty($posts)): ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 5rem; color: #64748b; background: rgba(30, 41, 59, 0.2); border-radius: 12px; border: 1px dashed rgba(255,255,255,0.1);">
            <p style="font-size: 1.2rem;">Ainda não publicámos nenhuma novidade oficial. Volte a acompanhar-nos em breve!</p>
        </div>
        <?php endif; ?>
    </div>
</div>
