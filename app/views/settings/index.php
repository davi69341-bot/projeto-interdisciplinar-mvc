<!-- Preferências locais de acessibilidade/tema e controle de privacidade da conta. -->
<div class="settings-page" data-site-settings>
    <header class="settings-header">
        <p class="settings-eyebrow">Seu espaço, do seu jeito</p>
        <h1>Configurações</h1>
        <p>
            Ajuste sua experiência e escolha como deseja participar da comunidade.
            As preferências de leitura ficam salvas neste navegador.
        </p>
    </header>

    <?php if (!empty($notice)): ?>
        <p class="settings-notice settings-notice-<?= e($notice['type']) ?>" role="status">
            <?= e($notice['message']) ?>
        </p>
    <?php endif; ?>

    <section class="settings-card settings-appearance-card" aria-labelledby="appearance-title">
        <div class="settings-card-heading">
            <i class="bi bi-moon-stars" aria-hidden="true"></i>
            <div>
                <h2 id="appearance-title">Aparência do site</h2>
                <p>Escolha uma atmosfera que combine com o seu momento. A preferência fica salva neste navegador.</p>
            </div>
        </div>

        <fieldset class="settings-theme-options">
            <legend>Escolher tema</legend>
            <label class="settings-theme-option">
                <span class="settings-theme-option-icon settings-theme-option-icon--system" aria-hidden="true">
                    <i class="bi bi-circle-half"></i>
                </span>
                <span class="settings-theme-option-copy">
                    <strong>Sistema</strong>
                    <small>Acompanha seu dispositivo</small>
                </span>
                <input type="radio" name="theme" value="system" data-preference="theme">
            </label>
            <label class="settings-theme-option">
                <span class="settings-theme-option-icon settings-theme-option-icon--light" aria-hidden="true">
                    <i class="bi bi-sun"></i>
                </span>
                <span class="settings-theme-option-copy">
                    <strong>Claro</strong>
                    <small>Leve e luminoso</small>
                </span>
                <input type="radio" name="theme" value="light" data-preference="theme">
            </label>
            <label class="settings-theme-option">
                <span class="settings-theme-option-icon settings-theme-option-icon--dark" aria-hidden="true">
                    <i class="bi bi-moon-stars"></i>
                </span>
                <span class="settings-theme-option-copy">
                    <strong>Escuro</strong>
                    <small>Azul noturno, violeta e turquesa</small>
                </span>
                <input type="radio" name="theme" value="dark" data-preference="theme">
            </label>
        </fieldset>
    </section>

    <?php if ($canManagePrivacy): ?>
        <section class="settings-card" aria-labelledby="privacy-title">
            <div class="settings-card-heading">
                <i class="bi bi-eye" aria-hidden="true"></i>
                <div>
                    <h2 id="privacy-title">Sua presença na comunidade</h2>
                    <p>Você decide se outras pessoas podem encontrar seu perfil no diretório.</p>
                </div>
            </div>

            <form method="post" action="<?= url('settings/visibility') ?>" class="settings-privacy-form">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <div class="settings-option">
                    <div class="settings-option-copy">
                        <label for="community-visibility">Mostrar meu perfil na comunidade</label>
                        <p id="community-visibility-help">
                            Quando desativado, seu perfil sai da busca e não pode ser aberto por outras pessoas.
                            Você, moderadores e administradores ainda podem acessá-lo.
                        </p>
                    </div>
                    <input id="community-visibility" name="visivel_comunidade" type="checkbox" value="1"
                        aria-describedby="community-visibility-help"
                        <?= $communityVisible ? 'checked' : '' ?>>
                </div>
                <button class="settings-privacy-save" type="submit">
                    <i class="bi bi-shield-check" aria-hidden="true"></i> Salvar privacidade
                </button>
            </form>
        </section>
    <?php else: ?>
        <section class="settings-card settings-account-note" aria-labelledby="privacy-title">
            <div class="settings-card-heading">
                <i class="bi bi-eye" aria-hidden="true"></i>
                <div>
                    <h2 id="privacy-title">Privacidade da conta</h2>
                    <p>As preferências de aparência e acessibilidade desta página funcionam sem login.</p>
                </div>
            </div>
            <p>Entre na sua conta para controlar se seu perfil aparece no diretório da comunidade.</p>
            <a class="settings-login-link" href="<?= url('auth/login') ?>">
                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar para gerenciar a privacidade
            </a>
        </section>
    <?php endif; ?>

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
