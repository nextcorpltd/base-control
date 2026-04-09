<div>
    <h2><?= htmlspecialchars($heading) ?></h2>
    <p><?= htmlspecialchars($message) ?></p>

    <!-- Exibindo HTML que veio do Banco de Dados com segurança usando tags corretas -->
    <div style="background: #fff; padding: 20px; border: 1px solid #ddd; margin-bottom: 20px;">
        <?= $db_content ?>
    </div>

    <div style="margin-top: 20px; padding: 15px; border-left: 4px solid #3498db; background-color: #e8f4f8;">
        <strong>Dica:</strong> Inspecione a página ou olhe o <code>&lt;head&gt;</code> para ver as tags <code>&lt;meta&gt;</code> puxadas diretamente do <strong>PostgreSQL</strong> via Herd!
    </div>
</div>
