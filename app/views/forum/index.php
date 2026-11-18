<section class="forum-page">
    <header class="forum-hero">
        <div class="forum-hero-copy">
            <p class="eyebrow">Comunidade entrenós</p>
            <h1>Fórum para conversar, acolher e compartilhar.</h1>
            <p>Um espaço para trocar informações com respeito e encontrar apoio sem julgamento.</p>
        </div>
        <aside class="forum-guideline" aria-label="Regras de participação">
            <span aria-hidden="true">♡</span>
            <p><strong>Antes de participar</strong><br>Escute com cuidado, respeite limites e cuide da privacidade de todos.</p>
        </aside>
    </header>

    <section aria-labelledby="forum-temas-titulo">
        <div class="forum-section-heading">
            <div>
                <p class="eyebrow">Comece por aqui</p>
                <h2 id="forum-temas-titulo">Temas para conversar</h2>
            </div>
            <p>Escolha uma conversa sobre cuidado, direitos e rede de apoio.</p>
        </div>
        <div class="forum-topic-grid">
            <article class="forum-topic-card">
                <span class="forum-topic-index">01</span>
                <div>
                    <p class="forum-topic-category">Informação</p>
                    <h3>Como reconhecer sinais de uma relação abusiva?</h3>
                    <p>Controle, ameaças e isolamento também são formas de violência.</p>
                </div>
                <span class="forum-topic-arrow" aria-hidden="true">→</span>
            </article>
            <article class="forum-topic-card">
                <span class="forum-topic-index">02</span>
                <div>
                    <p class="forum-topic-category">Rede de apoio</p>
                    <h3>Como apoiar alguém sem julgar?</h3>
                    <p>Escutar e respeitar o tempo de cada pessoa pode fazer diferença.</p>
                </div>
                <span class="forum-topic-arrow" aria-hidden="true">→</span>
            </article>
            <article class="forum-topic-card forum-topic-card-wide">
                <span class="forum-topic-index">03</span>
                <div>
                    <p class="forum-topic-category">Direitos</p>
                    <h3>Onde buscar orientação e ajuda?</h3>
                    <p>Conheça serviços de atendimento e informações confiáveis.</p>
                </div>
                <span class="forum-topic-arrow" aria-hidden="true">→</span>
            </article>
        </div>
    </section>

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
