<!-- Detalhes do tópico, ações de autoria/denúncia e respostas com seus formulários. -->
<div class="forum-page forum-topic-page">
    <div class="forum-topic-breadcrumb">
        <a href="<?= url('forum/index') ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar aos tópicos</a>
        <span><?= e($topic['category_name']) ?></span>
    </div>

    <?php if (!empty($notice)): ?>
        <p class="forum-comment-notice forum-comment-notice-<?= e($notice['type']) ?>" role="status">
            <?= e($notice['message']) ?>
        </p>
    <?php endif; ?>

    <article class="forum-topic-detail">
        <p class="forum-eyebrow">Tópico da comunidade</p>
        <h1><?= e($topic['title']) ?></h1>
        <div class="forum-topic-detail-meta">
            <span class="forum-topic-category"><?= e($topic['category_name']) ?></span>
            <span><?= e($topic['author_name']) ?></span>
            <time datetime="<?= e($topic['created_at']) ?>">
                <?= e(date('d/m/Y \à\s H:i', strtotime($topic['created_at']))) ?>
            </time>
        </div>
        <div class="forum-topic-detail-body"><?= nl2br(e($topic['body'])) ?></div>
        <?php if ($isAuthenticated): ?>
            <div class="forum-topic-actions">
                <?php if ((int) $topic['author_id'] === $viewerId || $canModerate): ?>
                    <a class="forum-content-edit-button forum-topic-edit-toggle"
                        href="#editar-topico-form-<?= (int) $topic['id'] ?>"
                        data-forum-topic-edit-toggle
                        aria-controls="editar-topico-form-<?= (int) $topic['id'] ?>"
                        aria-expanded="<?= $editingTopic ? 'true' : 'false' ?>">
                        <i class="bi bi-pencil" aria-hidden="true"></i> Editar tópico
                    </a>
                <?php endif; ?>

                <?php if ((int) $topic['author_id'] !== $viewerId): ?>
                    <?php if (!empty($topic['reported_by_me'])): ?>
                        <span class="forum-comment-reported forum-topic-report-status">
                            <i class="bi bi-flag-fill" aria-hidden="true"></i> Denúncia do tópico enviada
                        </span>
                    <?php else: ?>
                        <details class="forum-comment-report forum-topic-report">
                            <summary class="forum-topic-report-button">
                                <i class="bi bi-flag" aria-hidden="true"></i> Denunciar tópico
                            </summary>
                            <form method="post" action="<?= url('forum/reportTopic/' . (int) $topic['id']) ?>">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <label class="visually-hidden" for="motivo-topico">Motivo da denúncia</label>
                                <select id="motivo-topico" name="motivo" required>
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

                <?php if ((int) $topic['author_id'] === $viewerId): ?>
                    <form class="forum-topic-delete"
                        method="post"
                        action="<?= url('forum/deleteTopic/' . (int) $topic['id']) ?>"
                        onsubmit="return confirm('Deseja excluir este tópico? Esta ação não pode ser desfeita.');">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <button type="submit">
                            <i class="bi bi-trash3" aria-hidden="true"></i> Excluir tópico
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ($isAuthenticated && ((int) $topic['author_id'] === $viewerId || $canModerate)): ?>
            <form id="editar-topico-form-<?= (int) $topic['id'] ?>"
                class="forum-content-edit-form forum-topic-edit-form"
                method="post"
                action="<?= url('forum/updateTopic/' . (int) $topic['id']) ?>"
                <?= $editingTopic ? '' : 'hidden' ?>>
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <?php if (!empty($topicEditErrors)): ?>
                    <div class="forum-form-errors" role="alert">
                        <?php foreach ($topicEditErrors as $error): ?>
                            <p><?= e($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <label for="editar-topico-titulo">Título</label>
                <input id="editar-topico-titulo" name="titulo" type="text" maxlength="150" required
                    value="<?= e($oldTopicEdit['title'] ?? $topic['title']) ?>">
                <label for="editar-topico-texto">Texto</label>
                <textarea id="editar-topico-texto" name="texto" rows="5" maxlength="5000" required><?= e($oldTopicEdit['body'] ?? $topic['body']) ?></textarea>
                <button class="forum-content-edit-submit" type="submit">
                    Salvar alterações <i class="bi bi-check2" aria-hidden="true"></i>
                </button>
            </form>
            <noscript>
                <style>
                    .forum-topic-edit-form[hidden] { display: grid !important; }
                </style>
            </noscript>
        <?php endif; ?>
    </article>

    <div class="forum-reply-invitation">
        <a class="forum-reply-invitation-link" href="#responder">
            <span class="forum-reply-invitation-icon" aria-hidden="true">
                <i class="bi bi-chat-heart"></i>
            </span>
            <span class="forum-reply-invitation-copy">
                <strong>Tem algo a acrescentar?</strong>
                <small>
                    <?php if ((int) $topic['reply_count'] > 0): ?>
                        <?= (int) $topic['reply_count'] ?> <?= (int) $topic['reply_count'] === 1 ? 'pessoa já respondeu' : 'pessoas já responderam' ?>. Sua voz também tem espaço.
                    <?php else: ?>
                        Seja a primeira pessoa a responder com acolhimento.
                    <?php endif; ?>
                </small>
            </span>
            <span class="forum-reply-invitation-action">
                Responder <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
            </span>
        </a>
    </div>

    <!-- Respostas expõem curtidas, denúncia ou exclusão conforme a identidade do visitante. -->
    <section class="forum-comments" id="respostas" aria-labelledby="replies-title">
        <header class="forum-comments-heading">
            <div>
                <p class="forum-eyebrow">Conversa da comunidade</p>
                <h2 id="replies-title">Respostas</h2>
                <p>Responda com respeito e acolhimento. Cada pessoa tem seu próprio tempo e contexto.</p>
            </div>
            <span class="forum-comment-count">
                <?= count($comments) ?> <?= count($comments) === 1 ? 'resposta' : 'respostas' ?>
            </span>
        </header>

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
                                <p><?= nl2br(e($comment['body'])) ?></p>
                                <div class="forum-comment-actions">
                                    <?php if ($isAuthenticated): ?>
                                        <form method="post" action="<?= url('forum/toggleLike/' . (int) $comment['id']) ?>"
                                            data-forum-like-form>
                                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                            <button class="forum-comment-action<?= !empty($comment['liked_by_me']) ? ' is-liked' : '' ?>"
                                                type="submit"
                                                aria-pressed="<?= !empty($comment['liked_by_me']) ? 'true' : 'false' ?>">
                                                <i class="bi bi-heart-fill" aria-hidden="true"></i>
                                                <span data-forum-like-label><?= !empty($comment['liked_by_me']) ? 'Curtido' : 'Curtir' ?></span>
                                                <span class="forum-comment-action-count" data-forum-like-count><?= (int) $comment['like_count'] ?></span>
                                            </button>
                                            <span class="forum-comment-like-status" data-forum-like-status
                                                role="status" aria-live="polite" hidden></span>
                                        </form>
                                    <?php else: ?>
                                        <a class="forum-comment-action" href="<?= url('auth/login') ?>">
                                            <i class="bi bi-heart-fill" aria-hidden="true"></i>
                                            <span>Curtir</span>
                                            <span class="forum-comment-action-count"><?= (int) $comment['like_count'] ?></span>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($isAuthenticated && ((int) $comment['user_id'] === $viewerId || $canModerate)): ?>
                                        <div class="forum-comment-edit">
                                            <details class="forum-content-edit forum-comment-edit-toggle"
                                                <?= (int) $editingCommentId === (int) $comment['id'] ? 'open' : '' ?>>
                                                <summary class="forum-content-edit-button">
                                                    <i class="bi bi-pencil" aria-hidden="true"></i> Editar
                                                </summary>
                                            </details>
                                            <form class="forum-content-edit-form forum-comment-edit-form" method="post"
                                                action="<?= url('forum/updateComment/' . (int) $comment['id']) ?>">
                                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                                <?php if ((int) $editingCommentId === (int) $comment['id'] && !empty($commentEditErrors)): ?>
                                                    <div class="forum-form-errors" role="alert">
                                                        <?php foreach ($commentEditErrors as $error): ?>
                                                            <p><?= e($error) ?></p>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <label for="editar-comentario-<?= (int) $comment['id'] ?>">Texto da resposta</label>
                                                <textarea id="editar-comentario-<?= (int) $comment['id'] ?>"
                                                    name="comentario" rows="4" maxlength="2000" required><?= e(
                                                        (int) $editingCommentId === (int) $comment['id']
                                                            ? $oldCommentEdit
                                                            : $comment['body']
                                                    ) ?></textarea>
                                                <button class="forum-content-edit-submit" type="submit">
                                                    Salvar alterações <i class="bi bi-check2" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($isAuthenticated && (int) $comment['user_id'] === $viewerId): ?>
                                        <form class="forum-comment-delete"
                                            method="post"
                                            action="<?= url('forum/deleteComment/' . (int) $comment['id']) ?>"
                                            onsubmit="return confirm('Deseja excluir esta resposta? Esta ação não pode ser desfeita.');">
                                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                            <button type="submit">
                                                <i class="bi bi-trash3" aria-hidden="true"></i> Excluir
                                            </button>
                                        </form>
                                    <?php elseif ($isAuthenticated): ?>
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
                        <h3>Este tópico ainda não tem respostas.</h3>
                        <p>Você pode ajudar a iniciar uma conversa respeitosa.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- O formulário de resposta é substituído por instruções de login para visitantes. -->
            <aside class="forum-comment-compose" id="responder" tabindex="-1"
                aria-labelledby="reply-compose-title">
                <p class="forum-eyebrow">Sua voz importa</p>
                <h3 id="reply-compose-title">Escreva uma resposta</h3>
                <p class="forum-comment-compose-guidance">
                    Escreva no seu tempo. Sua resposta será compartilhada com a comunidade ao publicar.
                </p>

                <?php if (isset($commentErrors['comment'])): ?>
                    <p class="forum-comment-error" role="alert"><?= e($commentErrors['comment']) ?></p>
                <?php endif; ?>

                <?php if ($isAuthenticated): ?>
                    <form method="post" action="<?= url('forum/storeComment/' . (int) $topic['id']) ?>">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <label for="nova-resposta">Responda com cuidado e respeito.</label>
                        <textarea id="nova-resposta" name="comentario" rows="5" maxlength="2000" required
                            data-character-counter="resposta"
                            placeholder="Escreva sua resposta..."><?= e($oldComment) ?></textarea>
                        <div class="forum-comment-form-footer">
                            <div class="forum-comment-character-counter">
                                <div class="forum-comment-character-meter" role="progressbar"
                                    aria-label="Caracteres usados na resposta"
                                    aria-valuemin="0" aria-valuemax="2000" aria-valuenow="0"
                                    data-character-meter="resposta">
                                    <span></span>
                                </div>
                                <span data-character-count="resposta">0 de 2.000 caracteres</span>
                            </div>
                            <button class="forum-comment-submit" type="submit">
                                Publicar resposta <i class="bi bi-send" aria-hidden="true"></i>
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <p class="forum-comment-login-copy">Entre na sua conta para responder, curtir ou denunciar uma resposta.</p>
                    <a class="forum-comment-login-button" href="<?= url('auth/login') ?>">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar para participar
                    </a>
                    <a class="forum-comment-signup" href="<?= url('user/create') ?>">Criar uma conta</a>
                <?php endif; ?>
            </aside>
        </div>
    </section>

    <div class="forum-back-link">
        <a href="<?= url('forum/index') ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar aos temas e tópicos</a>
        <span>Informação, acolhimento e caminhos de apoio.</span>
    </div>
</div>
