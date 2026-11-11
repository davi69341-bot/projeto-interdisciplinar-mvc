<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-4"><?= e($title) ?></h1>

                <form method="post" action="<?= url('user/update/' . (int) $user['id']) ?>" data-validate novalidate>
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input id="name" name="name"
                            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            value="<?= e($old['name'] ?? '') ?>">
                        <div class="invalid-feedback"><?= e($errors['name'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="last_name" class="form-label">Sobrenome</label>
                        <input id="last_name" name="last_name"
                            class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>"
                            value="<?= e($old['last_name'] ?? '') ?>">
                        <div class="invalid-feedback"><?= e($errors['last_name'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input id="email" name="email"
                            class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                            value="<?= e($old['email'] ?? '') ?>">
                        <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="cpf" class="form-label">CPF</label>
                        <input id="cpf" name="cpf" maxlength="14" placeholder="000.000.000-00"
                            class="form-control <?= isset($errors['cpf']) ? 'is-invalid' : '' ?>"
                            value="<?= e(format_cpf($old['cpf'] ?? '')) ?>">
                        <div class="invalid-feedback"><?= e($errors['cpf'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="birth_date" class="form-label">Data de nascimento</label>
                        <input id="birth_date" type="date" name="birth_date"
                            class="form-control <?= isset($errors['birth_date']) ? 'is-invalid' : '' ?>"
                            value="<?= e($old['birth_date'] ?? '') ?>">
                        <div class="invalid-feedback"><?= e($errors['birth_date'] ?? '') ?></div>
                    </div>

                    <button type="submit" class="btn btn-primary">Salvar alterações</button>
                    <a class="btn btn-outline-secondary" href="<?= url('user/index') ?>">Cancelar</a>
                </form>
            </div>
        </div>

    </div>
</div>