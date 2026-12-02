<!-- Formulário de login, mensagens de validação e opções demonstrativas de acesso social. -->
<section class="login-page" aria-labelledby="login-title">
    <div class="login-intro">
        <p class="login-eyebrow">Que bom ter você de volta</p>
        <h1 id="login-title">Seu espaço de escuta continua aqui.</h1>
        <p>Entre para continuar sua conversa com a comunidade, no seu tempo e do seu jeito.</p>
        <div class="login-note">
            <span aria-hidden="true">✦</span>
            <p>Você merece ser ouvida com respeito e acolhimento.</p>
        </div>
    </div>

    <div class="login-card">
        <p class="login-card-label">Bem-vinda de volta</p>
        <h2>Acesse sua conta</h2>
        <p class="login-card-copy">Informe seus dados para entrar.</p>

        <?php if ($registered): ?>
            <p class="login-success" role="status">Conta criada! Agora entre com seu e-mail e senha.</p>
        <?php endif; ?>

        <?php if (isset($errors['login'])): ?>
            <p class="login-error" role="alert"><?= e($errors['login']) ?></p>
        <?php endif; ?>

        <form method="post" action="<?= url('auth/login') ?>">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

            <div class="login-field">
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" autocomplete="email" required>
            </div>

            <div class="login-field">
                <label for="password">Senha</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>

            <button type="submit" class="login-submit">Entrar na comunidade</button>
        </form>

        <section class="social-auth" aria-labelledby="login-social-title">
            <h3 id="login-social-title" class="social-auth-title">Ou entre com</h3>
            <div class="social-auth-options">
                <button class="social-auth-button social-auth-twitter" type="button" disabled>
                    <i class="bi bi-twitter-x" aria-hidden="true"></i> Twitter
                </button>
                <button class="social-auth-button social-auth-google" type="button" disabled>
                    <i class="bi bi-google" aria-hidden="true"></i> Google
                </button>
                <button class="social-auth-button social-auth-facebook" type="button" disabled>
                    <i class="bi bi-facebook" aria-hidden="true"></i> Facebook
                </button>
            </div>
            <p class="social-auth-note">Opções ilustrativas; o acesso por redes sociais ainda não está disponível.</p>
        </section>

        <p class="login-signup">Ainda não tem uma conta? <a href="<?= url('user/create') ?>">Criar conta</a></p>
    </div>
</section>
