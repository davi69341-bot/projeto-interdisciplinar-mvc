<section class="row justify-content-center" aria-labelledby="profile-title">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <i class="bi bi-person-circle fs-1 text-secondary" aria-hidden="true"></i>
                    <div>
                        <p class="text-uppercase text-secondary small fw-bold mb-1">Minha conta</p>
                        <h1 id="profile-title" class="h3 mb-0"><?= e($user['name']) ?> <?= e($user['last_name']) ?></h1>
                    </div>
                </div>

                <dl class="mb-0">
                    <dt class="text-secondary small">Nome</dt>
                    <dd class="mb-3"><?= e($user['name']) ?> <?= e($user['last_name']) ?></dd>

                    <dt class="text-secondary small">E-mail</dt>
                    <dd class="mb-0"><?= e($user['email']) ?></dd>
                </dl>
            </div>
        </div>
    </div>
</section>
