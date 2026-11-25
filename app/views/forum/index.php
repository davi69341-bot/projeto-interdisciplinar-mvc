<div class="forum-page">
    <section class="forum-hero" aria-labelledby="forum-title">
        <div class="forum-hero-copy">
            <p class="forum-eyebrow"><span aria-hidden="true">✳</span> Informação e acolhimento</p>
            <h1 id="forum-title">Entre nós, a conversa pode <em>começar.</em></h1>
            <p class="forum-intro">
                Um lugar para compartilhar informação, encontrar acolhimento e conversar
                com respeito. A comunidade já pode participar.
            </p>
            <div class="forum-hero-note">
                <span class="forum-note-mark" aria-hidden="true">♡</span>
                <span>Leia e compartilhe comentários com respeito e cuidado.</span>
            </div>
        </div>
        <div class="forum-hero-art" aria-hidden="true">
            <img class="forum-hero-photo" src="<?= asset('img/site/forum-comunidade.jpg') ?>" alt="">
            <div class="forum-art-message">
                <span>VOZES DA COMUNIDADE</span>
                <p>Conexões que<br><strong>fazem a rede crescer.</strong></p>
                <span class="forum-art-flower">✳</span>
            </div>
        </div>
    </section>

    <div class="forum-content-grid">
        <section class="forum-topics" aria-labelledby="topics-title">
            <header class="forum-section-heading">
                <div>
                    <p class="forum-eyebrow">Temas para conhecer</p>
                    <h2 id="topics-title">Por onde podemos começar</h2>
                </div>
                <span class="forum-topic-count">03 temas</span>
            </header>

            <div class="forum-topic-list">
                <article class="forum-topic-card forum-topic-card-rose">
                    <span class="forum-topic-icon" aria-hidden="true"><i class="bi bi-shield-exclamation"></i></span>
                    <div class="forum-topic-copy">
                        <span class="forum-topic-category">Informação</span>
                        <h3>Como reconhecer sinais de uma relação abusiva?</h3>
                        <p>Controle, ameaças e isolamento também são formas de violência. Reconhecer esses sinais pode ser um primeiro passo.</p>
                        <span class="forum-topic-prompt"><span aria-hidden="true">✳</span> Tema para reflexão</span>
                    </div>
                </article>

                <article class="forum-topic-card forum-topic-card-lilac">
                    <span class="forum-topic-icon" aria-hidden="true"><i class="bi bi-people"></i></span>
                    <div class="forum-topic-copy">
                        <span class="forum-topic-category">Rede de apoio</span>
                        <h3>Como apoiar alguém sem julgar?</h3>
                        <p>Escutar, acreditar e respeitar o tempo de cada pessoa pode fazer diferença na construção de caminhos possíveis.</p>
                        <span class="forum-topic-prompt"><span aria-hidden="true">✳</span> Tema para reflexão</span>
                    </div>
                </article>

                <article class="forum-topic-card forum-topic-card-sand">
                    <span class="forum-topic-icon" aria-hidden="true"><i class="bi bi-journal-text"></i></span>
                    <div class="forum-topic-copy">
                        <span class="forum-topic-category">Direitos e serviços</span>
                        <h3>Onde buscar orientação e ajuda?</h3>
                        <p>Conhecer serviços de atendimento e informações confiáveis ajuda a encontrar apoio de forma segura.</p>
                        <span class="forum-topic-prompt"><span aria-hidden="true">✳</span> Tema para reflexão</span>
                    </div>
                </article>
            </div>
        </section>

        <aside class="forum-sidebar" aria-label="Informações sobre o fórum">
            <section class="forum-welcome-card">
                <span class="forum-sidebar-symbol" aria-hidden="true">♡</span>
                <p class="forum-sidebar-label">Um lembrete importante</p>
                <h2>Você não precisa compartilhar nada para pertencer.</h2>
                <p>Compartilhe apenas o que se sentir confortável. A conversa deve acolher diferentes histórias, sem julgamentos.</p>
                <span class="forum-card-caption">NO SEU TEMPO, DO SEU JEITO</span>
            </section>

            <section class="forum-guidelines" aria-labelledby="guidelines-title">
                <p class="forum-eyebrow">Nossos princípios</p>
                <h2 id="guidelines-title">Um espaço de cuidado</h2>
                <ul>
                    <li><span aria-hidden="true">01</span> Escutar sem julgar</li>
                    <li><span aria-hidden="true">02</span> Respeitar cada história</li>
                    <li><span aria-hidden="true">03</span> Compartilhar informação responsável</li>
                </ul>
            </section>

            <a class="forum-help-card" href="tel:180">
                <span class="forum-help-number">180</span>
                <span class="forum-help-copy">
                    <strong>Precisa de apoio?</strong>
                    <small>Central de Atendimento à Mulher · gratuita, 24 horas</small>
                </span>
                <span class="forum-help-arrow" aria-hidden="true"><i class="bi bi-telephone"></i></span>
            </a>
        </aside>
    </div>

    <section class="forum-comments" id="comentarios" aria-labelledby="comentarios-titulo">
        <header class="forum-comments-heading">
            <div>
                <p class="forum-eyebrow">Conversa da comunidade</p>
                <h2 id="comentarios-titulo">Comentários da comunidade</h2>
                <p>Compartilhe uma ideia, uma dúvida ou uma palavra de apoio com respeito.</p>
            </div>
            <span class="forum-comment-count">
                <?= count($comments) ?> <?= count($comments) === 1 ? 'comentário' : 'comentários' ?>
            </span>
        </header>

        <?php if (!empty($notice)): ?>
            <p class="forum-comment-notice forum-comment-notice-<?= e($notice['type']) ?>" role="status">
                <?= e($notice['message']) ?>
            </p>
        <?php endif; ?>

        <div class="forum-comments-layout">
            <div class="forum-comment-list">
                <?php if ($comments): ?>
                    <?php foreach ($comments as $comment): ?>
                        <article class="forum-comment" id="comentario-<?= (int) $comment['id'] ?>">
                            <span class="forum-comment-avatar" aria-hidden="true">
                                <?= e(mb_strtoupper(mb_substr($comment['name'], 0, 1, 'UTF-8'), 'UTF-8')) ?>
                            </span>
                            <div class="forum-comment-content">
                                <header>
                                    <h3><?= e(trim($comment['name'] . ' ' . $comment['last_name'])) ?></h3>
                                    <time datetime="<?= e($comment['created_at']) ?>">
                                        <?= e(date('d/m/Y \à\s H:i', strtotime($comment['created_at']))) ?>
                                    </time>
                                </header>
                                <span class="forum-comment-category">
                                    <?= e($categories[$comment['category']] ?? $categories['reflexao']) ?>
                                </span>
                                <p><?= nl2br(e($comment['body'])) ?></p>
                                <div class="forum-comment-actions">
                                    <?php if ($isAuthenticated): ?>
                                        <form method="post" action="<?= url('forum/toggleLike/' . (int) $comment['id']) ?>">
                                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                            <button class="forum-comment-action<?= !empty($comment['liked_by_me']) ? ' is-liked' : '' ?>"
                                                type="submit"
                                                aria-pressed="<?= !empty($comment['liked_by_me']) ? 'true' : 'false' ?>">
                                                <i class="bi bi-heart-fill" aria-hidden="true"></i>
                                                <span><?= !empty($comment['liked_by_me']) ? 'Curtido' : 'Curtir' ?></span>
                                                <span class="forum-comment-action-count"><?= (int) $comment['like_count'] ?></span>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <a class="forum-comment-action" href="<?= url('auth/login') ?>">
                                            <i class="bi bi-heart-fill" aria-hidden="true"></i>
                                            <span>Curtir</span>
                                            <span class="forum-comment-action-count"><?= (int) $comment['like_count'] ?></span>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($isAuthenticated && (int) $comment['user_id'] !== $viewerId): ?>
                                        <?php if (!empty($comment['reported_by_me'])): ?>
                                            <span class="forum-comment-reported">
                                                <i class="bi bi-flag-fill" aria-hidden="true"></i> Denúncia enviada
                                            </span>
                                        <?php else: ?>
                                            <details class="forum-comment-report">
                                                <summary><i class="bi bi-flag" aria-hidden="true"></i> Denunciar</summary>
                                                <form method="post" action="<?= url('forum/reportComment/' . (int) $comment['id']) ?>">
                                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                                    <label class="visually-hidden" for="motivo-<?= (int) $comment['id'] ?>">Motivo da denúncia</label>
                                                    <select id="motivo-<?= (int) $comment['id'] ?>" name="motivo" required>
                                                        <option value="">Selecione um motivo</option>
                                                        <?php foreach ($reportReasons as $reason => $label): ?>
                                                            <option value="<?= e($reason) ?>"><?= e($label) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="submit">Enviar denúncia</button>
                                                </form>
                                            </details>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="forum-comments-empty">
                        <span aria-hidden="true">♡</span>
                        <h3>A conversa começa com acolhimento.</h3>
                        <p>Ainda não há comentários. Se quiser, você pode iniciar a conversa.</p>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="forum-comment-compose">
                <p class="forum-eyebrow">Sua voz importa</p>
                <h3>Deixe um comentário</h3>

                <?php if ($isAuthenticated): ?>
                    <?php if (isset($errors['comentario'])): ?>
                        <p class="forum-comment-error" role="alert"><?= e($errors['comentario']) ?></p>
                    <?php endif; ?>
                    <?php if (isset($errors['categoria'])): ?>
                        <p class="forum-comment-error" role="alert"><?= e($errors['categoria']) ?></p>
                    <?php endif; ?>

                    <?php if ($canComment): ?>
                        <form method="post" action="<?= url('forum/storeComment') ?>">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <label for="novo-comentario">
                                Escreva com respeito e acolhimento, <?= e($userName) ?>.
                            </label>
                            <label for="categoria-comentario">Categoria do comentário</label>
                            <select id="categoria-comentario" name="categoria" required>
                                <?php foreach ($categories as $value => $label): ?>
                                    <option value="<?= e($value) ?>"<?= $oldCategory === $value ? ' selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <textarea id="novo-comentario" name="comentario" rows="5"
                                maxlength="2000" required
                                placeholder="Compartilhe uma reflexão ou palavra de apoio..."><?= e($oldComment) ?></textarea>
                            <div class="forum-comment-form-footer">
                                <span>Até 2.000 caracteres</span>
                                <button type="submit"><i class="bi bi-send" aria-hidden="true"></i> Publicar comentário</button>
                            </div>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="forum-comment-login-copy">
                        Entre na sua conta para participar da conversa. Ainda não tem uma conta?
                    </p>
                    <a class="forum-comment-login-button" href="<?= url('auth/login') ?>"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar para comentar</a>
                    <a class="forum-comment-signup" href="<?= url('user/create') ?>">Criar uma conta</a>
                <?php endif; ?>
            </aside>
        </div>
    </section>

    <div class="forum-back-link">
        <a href="<?= url('home/index') ?>"><i class="bi bi-house" aria-hidden="true"></i> Voltar para a página inicial</a>
        <span>Informação, acolhimento e caminhos de apoio.</span>
    </div>
</div>
