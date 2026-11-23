<section class="signup-page" aria-labelledby="signup-title">
    <div class="signup-intro">
        <div class="signup-intro-art" aria-hidden="true">
            <span class="signup-art-spark signup-art-spark-one">✦</span>
            <span class="signup-art-orbit">
                entre<br><strong>nós</strong>
            </span>
            <span class="signup-art-spark signup-art-spark-two">♡</span>
        </div>
        <p class="eyebrow">Um espaço de acolhimento</p>
        <h1 id="signup-title">Vamos criar seu espaço por aqui.</h1>
        <p class="signup-intro-copy">Um lugar para encontrar informação, conhecer as conversas da comunidade e participar no seu próprio ritmo.</p>
        <ul class="signup-benefits">
            <li>
                <span class="signup-benefit-number">01</span>
                <span><strong>Explore novos conteúdos</strong><small>Encontre conversas e informação para o seu dia a dia.</small></span>
            </li>
            <li>
                <span class="signup-benefit-number">02</span>
                <span><strong>Participe no seu tempo</strong><small>Compartilhe apenas o que desejar, quando se sentir à vontade.</small></span>
            </li>
            <li>
                <span class="signup-benefit-number">03</span>
                <span><strong>Conte com informação</strong><small>Acesse caminhos de apoio e orientações úteis.</small></span>
            </li>
        </ul>
        <div class="signup-intro-note">
            <span aria-hidden="true">✳</span>
            <span>Seu espaço começa com um passo de cada vez.</span>
        </div>
    </div>

    <div class="signup-card">
        <div class="signup-card-heading">
            <p class="eyebrow">Cadastro</p>
            <h2>Seus dados</h2>
            <p>Crie sua senha com pelo menos 8 caracteres para concluir o cadastro.</p>
        </div>

        <form method="post" action="<?= url('user/store') ?>" data-validate novalidate>
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

            <div class="signup-fields">
                <div class="signup-field">
                    <label for="name" class="form-label">Nome</label>
                    <input id="name" name="name"
                        class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                        value="<?= e($old['name'] ?? '') ?>">
                    <div class="invalid-feedback"><?= e($errors['name'] ?? '') ?></div>
                </div>

                <div class="signup-field">
                    <label for="last_name" class="form-label">Sobrenome</label>
                    <input id="last_name" name="last_name"
                        class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>"
                        value="<?= e($old['last_name'] ?? '') ?>">
                    <div class="invalid-feedback"><?= e($errors['last_name'] ?? '') ?></div>
                </div>

                <div class="signup-field signup-field-wide">
                    <label for="email" class="form-label">E-mail</label>
                    <input id="email" name="email" type="email"
                        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        value="<?= e($old['email'] ?? '') ?>">
                    <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
                </div>

                <div class="signup-field">
                    <label for="password" class="form-label">Senha</label>
                    <input id="password" type="password" name="password" autocomplete="new-password"
                        minlength="8" maxlength="72" required
                        class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= e($errors['password'] ?? '') ?></div>
                </div>

                <div class="signup-field">
                    <label for="password_confirmation" class="form-label">Confirme a senha</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        autocomplete="new-password" minlength="8" maxlength="72" required
                        class="form-control <?= isset($errors['password_confirmation']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= e($errors['password_confirmation'] ?? '') ?></div>
                </div>
            </div>

            <div class="signup-actions">
                <button type="submit" class="button button-dark">Criar minha conta</button>
                <a class="signup-cancel" href="<?= url('auth/login') ?>">Já tenho cadastro</a>
            </div>
        </form>
    </div>
</section>