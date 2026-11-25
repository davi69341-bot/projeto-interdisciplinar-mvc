<div class="settings-page" data-site-settings>
    <header class="settings-header">
        <p class="settings-eyebrow">Seu espaço, do seu jeito</p>
        <h1>Configurações</h1>
        <p>
            Ajuste a leitura e a apresentação do site às suas preferências.
            As escolhas ficam salvas neste navegador.
        </p>
    </header>

    <section class="settings-card" aria-labelledby="accessibility-title">
        <div class="settings-card-heading">
            <i class="bi bi-universal-access" aria-hidden="true"></i>
            <div>
                <h2 id="accessibility-title">Acessibilidade</h2>
                <p>Adapte a exibição para ler e navegar com mais conforto.</p>
            </div>
        </div>

        <div class="settings-option">
            <div class="settings-option-copy">
                <label for="settings-font-size">Tamanho do texto</label>
                <p id="settings-font-help">Amplie os textos do site sem alterar o zoom do navegador.</p>
            </div>
            <select id="settings-font-size" data-preference="fontSize" aria-describedby="settings-font-help">
                <option value="normal">Padrão</option>
                <option value="large">Grande</option>
                <option value="larger">Muito grande</option>
            </select>
        </div>

        <div class="settings-option">
            <div class="settings-option-copy">
                <label for="settings-contrast">Aumentar contraste</label>
                <p id="settings-contrast-help">Reforce a diferença visual entre conteúdo e elementos da página.</p>
            </div>
            <input id="settings-contrast" type="checkbox" data-preference="highContrast" aria-describedby="settings-contrast-help">
        </div>

        <div class="settings-option">
            <div class="settings-option-copy">
                <label for="settings-motion">Reduzir animações</label>
                <p id="settings-motion-help">Diminua movimentos e transições visuais do site.</p>
            </div>
            <input id="settings-motion" type="checkbox" data-preference="reduceMotion" aria-describedby="settings-motion-help">
        </div>

        <div class="settings-option">
            <div class="settings-option-copy">
                <label for="settings-spacing">Espaçamento confortável</label>
                <p id="settings-spacing-help">Aumente o espaço entre linhas para facilitar a leitura.</p>
            </div>
            <input id="settings-spacing" type="checkbox" data-preference="relaxedSpacing" aria-describedby="settings-spacing-help">
        </div>
    </section>

    <div class="settings-actions">
        <p class="settings-status" role="status" aria-live="polite" data-settings-status>
            Suas preferências são aplicadas automaticamente.
        </p>
        <button class="settings-reset" type="button" data-reset-settings>
            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
            Restaurar padrão
        </button>
    </div>
</div>
