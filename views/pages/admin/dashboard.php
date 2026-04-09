<h1 style="color: #f8fafc; font-size: 1.8rem; margin-top: 0; margin-bottom: 0.5rem; font-weight: 700; letter-spacing: -0.5px;">Olá, <?= htmlspecialchars($name) ?>!</h1>
<p style="color: #94a3b8; font-size: 1rem; margin-bottom: 2.5rem; max-width: 600px; line-height: 1.5;">Esta é a sua doca central. Num formato em desenvolvimento, em breve poderá gerir todo o fluxo do seu website a partir daqui.</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
    <div style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 12px; transition: transform 0.2s, box-shadow 0.2s; cursor: default;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 25px -5px rgba(0,0,0,0.5)'" onmouseout="this.style.transform='none'; this.style.boxShadow='none'">
        <div style="font-size: 0.8rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; margin-bottom: 0.8rem;">Banco de Dados</div>
        <div style="font-size: 2.5rem; font-weight: 700; color: #f8fafc;">Online</div>
        <div style="margin-top: 1rem; font-size: 0.85rem; color: #10b981;">Active Record Injetado &check;</div>
    </div>
    
    <div style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 12px; transition: transform 0.2s, box-shadow 0.2s; cursor: default;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 25px -5px rgba(0,0,0,0.5)'" onmouseout="this.style.transform='none'; this.style.boxShadow='none'">
        <div style="font-size: 0.8rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; margin-bottom: 0.8rem;">Integração SEO</div>
        <div style="font-size: 2.5rem; font-weight: 700; color: #f8fafc;">1/1</div>
        <div style="margin-top: 1rem; font-size: 0.85rem; color: #38bdf8;">Meta tags otimizadas</div>
    </div>
</div>
