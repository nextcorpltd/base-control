<h1>Acesso Seguro</h1>
<?php if (!empty($error)): ?>
    <div style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 0.9rem; border-radius: 6px; margin-bottom: 1.5rem; border: 1px solid rgba(239, 68, 68, 0.3); text-align: center; font-size: 0.9rem;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>
<form action="/admin/login" method="POST" style="display: flex; flex-direction: column; gap: 1.3rem;">
    <div>
        <label for="email" style="display: block; font-size: 0.8rem; font-weight: 600; color: #94a3b8; margin-bottom: 0.4rem;">E-mail do Administrador</label>
        <input type="email" name="email" id="email" required autocomplete="email" value="admin@email.com"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255,255,255,0.1); color: #fff; padding: 0.8rem; border-radius: 6px; font-family: inherit; font-size: 0.95rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'">
    </div>
    <div>
        <label for="password" style="display: block; font-size: 0.8rem; font-weight: 600; color: #94a3b8; margin-bottom: 0.4rem;">Passe de Acesso</label>
        <input type="password" name="password" id="password" required autocomplete="current-password"
               style="width: 100%; box-sizing: border-box; background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255,255,255,0.1); color: #fff; padding: 0.8rem; border-radius: 6px; font-family: inherit; font-size: 0.95rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#38bdf8'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'">
    </div>
    <button type="submit" style="background: #0ea5e9; color: white; border: none; padding: 0.9rem; border-radius: 6px; font-weight: 600; font-family: inherit; font-size: 0.95rem; cursor: pointer; transition: background 0.2s; margin-top: 0.5rem;" onmouseover="this.style.background='#0284c7'" onmouseout="this.style.background='#0ea5e9'">Entrar na Central</button>
</form>
