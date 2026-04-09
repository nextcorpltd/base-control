<div class="hero-section" style="text-align: center; padding: 4rem 0; margin-bottom: 5rem;">
    <h1 style="font-size: 4rem; letter-spacing: -1.5px; background: linear-gradient(135deg, #f8fafc 0%, #38bdf8 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 1.5rem;">
        <?= htmlspecialchars($heading ?? 'Bem-vindo') ?>
    </h1>
    <p style="font-size: 1.25rem; color: #94a3b8; max-width: 650px; margin: 0 auto; line-height: 1.8;">
        <?= htmlspecialchars($message ?? '') ?>
    </p>
</div>

<div class="db-content-area" style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); padding: 3.5rem; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
    <div style="display:flex; align-items: center; gap: 1rem; margin-bottom: 2.5rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 1.5rem;">
        <span style="background: rgba(56, 189, 248, 0.1); color: #38bdf8; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: 600; font-size: 0.8rem; letter-spacing: 0.5px; text-transform: uppercase;">Emissão Ao Vivo</span>
        <h3 style="margin: 0; color: #f8fafc;">Extração Natural da Base de Dados</h3>
    </div>
    
    <!-- Renderizador livre da Database -->
    <?= $db_content ?? '' ?>

</div>
