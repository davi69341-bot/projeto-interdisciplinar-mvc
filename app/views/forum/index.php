<section class="container py-4">
    <div class="mb-4">
        <h1>Fórum entrenós</h1>
        <p class="lead">Um espaço para informação, acolhimento e troca respeitosa.</p>
        <p>Compartilhe ideias com respeito. Para comentar, é necessário ter uma conta e entrar no site.</p>
    </div>

    <h2 class="h4 mb-3">Temas para conversar</h2>
    <div class="row g-3">
        <div class="col-md-6">
            <article class="card h-100">
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2">Informação</span>
                    <h3 class="h5 card-title">Como reconhecer sinais de uma relação abusiva?</h3>
                    <p class="card-text">Controle, ameaças e isolamento também são formas de violência.</p>
                </div>
            </article>
        </div>
        <div class="col-md-6">
            <article class="card h-100">
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2">Rede de apoio</span>
                    <h3 class="h5 card-title">Como apoiar alguém sem julgar?</h3>
                    <p class="card-text">Escutar e respeitar o tempo de cada pessoa pode fazer diferença.</p>
                </div>
            </article>
        </div>
        <div class="col-md-6">
            <article class="card h-100">
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2">Direitos</span>
                    <h3 class="h5 card-title">Onde buscar orientação e ajuda?</h3>
                    <p class="card-text">Conheça serviços de atendimento e informações confiáveis.</p>
                </div>
            </article>
        </div>
    </div>

    <section class="mt-4" aria-labelledby="comentarios-titulo">
        <h2 class="h4" id="comentarios-titulo">Comentários</h2>
        <p class="text-muted">Conversa sobre: Como reconhecer sinais de uma relação abusiva?</p>

        <div class="card">
            <div class="card-body">
                <?php if ($comments): ?>
                    <?php foreach ($comments as $comment): ?>
                        <article class="mb-3">
                            <h3 class="h6 mb-1"><?= e(trim($comment['name'] . ' ' . $comment['last_name'])) ?></h3>
                            <p class="mb-1"><?= nl2br(e($comment['body'])) ?></p>
                            <time class="text-muted" datetime="<?= e($comment['created_at']) ?>">
                                <?= e(date('d/m/Y H:i', strtotime($comment['created_at']))) ?>
                            </time>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Nenhum comentário ainda. Seja a primeira pessoa a participar.</p>
                <?php endif; ?>

                <?php if ($isAuthenticated): ?>
                    <?php if (isset($errors['comentario'])): ?>
                        <p class="text-danger" role="alert"><?= e($errors['comentario']) ?></p>
                    <?php endif; ?>

                    <form method="post" action="<?= url('forum/storeComment') ?>">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <div class="mb-3">
                            <label class="form-label" for="novo-comentario">
                                Deixe seu comentário, <?= e($userName) ?>
                            </label>
                            <textarea class="form-control" id="novo-comentario" name="comentario" rows="3"
                                maxlength="2000" required
                                placeholder="Escreva com respeito e acolhimento..."><?= e($oldComment) ?></textarea>
                        </div>
                        <button class="btn btn-primary" type="submit">Comentar</button>
                    </form>
                <?php else: ?>
                    <p class="mb-0">
                        <a href="<?= url('auth/login') ?>">Entre na sua conta</a>
                        ou <a href="<?= url('user/create') ?>">cadastre-se</a> para comentar.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <p class="mt-4"><a href="<?= url('home/index') ?>">Voltar para a página inicial</a></p>
</section>
