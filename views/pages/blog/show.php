<article style="max-width: 800px; margin: 0 auto; padding: 3rem 0;">
    <div style="text-align: center; margin-bottom: 4rem;">
        <a href="/blog" style="color: #94a3b8; text-decoration: none; font-size: 0.95rem; font-weight: 600; transition: color 0.2s; padding: 0.5rem 1rem; border-radius: 99px; background: rgba(255,255,255,0.05);" onmouseover="this.style.color='#f8fafc'; this.style.background='rgba(255,255,255,0.1)';" onmouseout="this.style.color='#94a3b8'; this.style.background='rgba(255,255,255,0.05)';">&larr; Regressar ao Dashboard Pessoal</a>
        
        <h1 style="font-size: 4rem; color: #f8fafc; margin-top: 3rem; margin-bottom: 1.5rem; line-height: 1.1; letter-spacing: -1.5px; font-weight: 800;">
            <?= htmlspecialchars($post['title']) ?>
        </h1>
        
        <div style="color: #38bdf8; font-size: 1rem; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase;">
            Emitido Publicamente: <strong><?= date('d M Y, H:i', strtotime($post['published_at'])) ?></strong>
        </div>
    </div>
    
    <div style="font-size: 1.15rem; color: #e2e8f0; line-height: 1.9; padding-bottom: 4rem; border-bottom: 1px solid rgba(255,255,255,0.05);">
        <!-- O CSS Base isolado formatará Págrafos, Quotes e Imagens na Perfeição! Text Render Livre! -->
        <?= $post['content'] ?>
    </div>
</article>
