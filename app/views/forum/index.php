<!-- Página do fórum: filtros, listagem paginada, formulário de tópico e orientações. -->
<div class="forum-page">
    <section class="forum-hero" aria-labelledby="forum-title">
        <div class="forum-hero-copy">
            <p class="forum-eyebrow"><span aria-hidden="true">✳</span> Informação e acolhimento</p>
            <h1 id="forum-title">Entre nós, a conversa pode <em>começar.</em></h1>
            <p class="forum-intro">
                Um lugar para compartilhar dúvidas, encontrar acolhimento e conversar
                com respeito. Escolha um tema ou comece um tópico.
            </p>
            <div class="forum-hero-note">
                <span class="forum-note-mark" aria-hidden="true">♡</span>
                <span>Compartilhe apenas o que se sentir confortável.</span>
            </div>
            <a class="forum-hero-publish" href="#novo-topico">Publicar</a>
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

    <!-- Categorias e cartões de tópicos formam a área principal de navegação do fórum. -->
    <div class="forum-content-grid">
        <section class="forum-topics" aria-labelledby="topics-title">
            <header class="forum-section-heading">
                <div>
                    <p class="forum-eyebrow">Temas para conversar</p>
                    <h2 id="topics-title">Tópicos da comunidade</h2>
                </div>
                <span class="forum-topic-count"><?= $totalTopics ?> <?= $totalTopics === 1 ? 'tópico' : 'tópicos' ?></span>
            </header>

            <!-- Os links aplicam um filtro navegável sem depender de JavaScript. -->
            <nav class="forum-category-filters" aria-label="Filtrar tópicos por tema">
                <a class="forum-category-filter<?= $selectedCategorySlug === '' ? ' is-active' : '' ?>"
                    href="<?= url('forum/index') ?>"<?= $selectedCategorySlug === '' ? ' aria-current="page"' : '' ?>>
                    Todos os temas
                </a>
                <?php foreach ($categories as $category): ?>
                    <a class="forum-category-filter<?= $selectedCategorySlug === $category['slug'] ? ' is-active' : '' ?>"
                        href="<?= url('forum/index') ?>?categoria=<?= rawurlencode($category['slug']) ?>"
                        <?= $selectedCategorySlug === $category['slug'] ? 'aria-current="page"' : '' ?>>
                        <?= e($category['name']) ?>
                        <span><?= (int) $category['topic_count'] ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </section>

        <!-- O botão progressivo usa AJAX quando possível e mantém um link de próxima página como fallback. -->
        <section class="forum-topic-results<?= $hasMoreTopics ? ' forum-topic-results--has-more' : '' ?>"
            aria-label="Conversas da comunidade">
            <div class="forum-topic-list" id="forum-topic-list">
                <?php if ($topics): ?>
                    <?php foreach ($topics as $topic): ?>
                        <?php require __DIR__ . '/topic-card.php'; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="forum-comments-empty forum-topic-empty">
                        <span aria-hidden="true"><i class="bi bi-chat-heart"></i></span>
                        <h3>Nenhum tópico neste tema ainda.</h3>
                        <p>Se quiser, você pode iniciar uma conversa com uma pergunta.</p>
                        <a class="forum-empty-action" href="#novo-topico">
                            Comece uma conversa
                            <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($hasMoreTopics): ?>
                <?php $progressPercent = (int) round(($loadedTopics / $totalTopics) * 100); ?>
                <div class="forum-load-more-panel">
                    <div class="forum-load-more-heading">
                        <span class="forum-load-more-flower" aria-hidden="true">✳</span>
                        <div>
                            <p class="forum-eyebrow">A conversa continua</p>
                            <p class="forum-load-more-progress-copy" data-forum-progress-copy>
                                <?= $loadedTopics ?> de <?= $totalTopics ?> tópicos explorados
                            </p>
                        </div>
                    </div>
                    <div class="forum-load-progress" role="progressbar"
                        aria-label="Tópicos carregados"
                        aria-valuemin="0" aria-valuemax="<?= $totalTopics ?>"
                        aria-valuenow="<?= $loadedTopics ?>">
                        <span style="width: <?= $progressPercent ?>%"></span>
                    </div>
                    <a class="forum-load-more-button"
                        href="<?= e($fallbackNextPageUrl) ?>"
                        data-forum-load-more
                        data-next-page="<?= e($moreTopicsUrl) ?>"
                        aria-controls="forum-topic-list">
                        <span class="forum-load-more-icon" aria-hidden="true"><i class="bi bi-chat-square-heart"></i></span>
                        <span class="forum-load-more-copy">
                            <strong data-forum-load-more-label>Ler mais tópicos</strong>
                            <small data-forum-load-more-count>
                                Mais <?= min(10, $totalTopics - $loadedTopics) ?> tópicos para explorar
                            </small>
                        </span>
                        <span class="forum-load-more-arrow" aria-hidden="true"><i class="bi bi-arrow-down-right"></i></span>
                    </a>
                    <p class="forum-load-more-status" data-forum-load-more-status
                        role="status" aria-live="polite" aria-atomic="true"></p>
                </div>
            <?php endif; ?>
        </section>

        <aside class="forum-sidebar" aria-label="Nossos princípios">
            <section class="forum-guidelines" aria-labelledby="guidelines-title">
                <p class="forum-eyebrow">Nossos princípios</p>
                <h2 id="guidelines-title">Um espaço de cuidado</h2>
                <ul>
                    <li><span aria-hidden="true">01</span> Escutar sem julgar</li>
                    <li><span aria-hidden="true">02</span> Respeitar cada história</li>
                    <li><span aria-hidden="true">03</span> Compartilhar informação responsável</li>
                </ul>
            </section>
        </aside>

        <a class="forum-help-card" href="tel:180">
            <span class="forum-help-number">180</span>
            <span class="forum-help-copy">
                <strong>Precisa de apoio?</strong>
                <small>Central de Atendimento à Mulher · gratuita, 24 horas</small>
            </span>
            <span class="forum-help-arrow" aria-hidden="true"><i class="bi bi-telephone"></i></span>
        </a>
    </div>

    <!-- Publicação autenticada e orientações de segurança para iniciar uma conversa. -->
    <div class="forum-compose-grid">
        <section class="forum-comment-compose forum-topic-compose" id="novo-topico" aria-labelledby="new-topic-title">
            <p class="forum-eyebrow">Sua voz importa</p>
            <h3 id="new-topic-title">Comece um tópico</h3>

            <?php if (!empty($notice)): ?>
                <p class="forum-comment-notice forum-comment-notice-<?= e($notice['type']) ?>" role="status">
                    <?= e($notice['message']) ?>
                </p>
            <?php endif; ?>

            <?php if ($isAuthenticated): ?>
                <?php if (!empty($topicErrors)): ?>
                    <div class="forum-form-errors" role="alert">
                        <?php foreach ($topicErrors as $error): ?>
                            <p><?= e($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="post" action="<?= url('forum/storeTopic') ?>">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <label for="topico-titulo">Pergunta ou título</label>
                    <input id="topico-titulo" name="titulo" type="text" maxlength="150" required
                        value="<?= e($oldTopic['title'] ?? '') ?>"
                        placeholder="Ex.: Como encontrar uma rede de apoio?">
                    <label for="topico-categoria">Tema</label>
                    <select id="topico-categoria" name="categoria" required>
                        <option value="">Escolha um tema</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>"
                                <?= (string) ($oldTopic['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="topico-texto">Conte mais sobre sua pergunta</label>
                    <textarea id="topico-texto" name="texto" rows="5" maxlength="5000" required
                        placeholder="Inclua o contexto que considerar importante."><?= e($oldTopic['body'] ?? '') ?></textarea>
                    <label class="forum-anonymous-option" for="topico-anonimo">
                        <input id="topico-anonimo" name="anonima" type="checkbox" value="1"
                            <?= !empty($oldTopic['anonymous']) ? 'checked' : '' ?>>
                        Publicar este tópico anonimamente
                    </label>
                    <div class="forum-comment-form-footer">
                        <span>Até 5.000 caracteres</span>
                        <button type="submit"><i class="bi bi-send" aria-hidden="true"></i> Publicar tópico</button>
                    </div>
                </form>
            <?php else: ?>
                <p class="forum-comment-login-copy">Entre na sua conta para iniciar um tópico e participar das conversas.</p>
                <a class="forum-comment-login-button" href="<?= url('auth/login') ?>">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar para participar
                </a>
                <a class="forum-comment-signup" href="<?= url('user/create') ?>">Criar uma conta</a>
            <?php endif; ?>
        </section>

        <aside class="forum-sidebar forum-compose-sidebar" aria-label="Cuidados e sugestões para iniciar um tópico">
            <section class="forum-safety-note" aria-labelledby="forum-safety-title">
                <div class="forum-safety-note-heading">
                    <span class="forum-safety-note-icon" aria-hidden="true">
                        <i class="bi bi-shield-check"></i>
                    </span>
                    <span class="forum-safety-note-label">Compartilhe com cuidado</span>
                </div>
                <h3 id="forum-safety-title">Sua história, no seu tempo.</h3>
                <p>
                    Evite incluir endereço, telefone ou detalhes que identifiquem você ou outras pessoas.
                </p>
                <?php if ($isAuthenticated): ?>
                    <a href="#topico-anonimo">
                        Você também pode publicar anonimamente
                        <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                    </a>
                <?php else: ?>
                    <a href="<?= url('auth/login') ?>">
                        Entre para iniciar uma conversa
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </section>

            <section class="forum-writing-prompt" aria-labelledby="forum-writing-prompt-title">
                <div class="forum-writing-prompt-heading">
                    <span class="forum-writing-prompt-icon" aria-hidden="true">
                        <i class="bi bi-chat-square-heart"></i>
                    </span>
                    <p class="forum-eyebrow">Ideias para começar</p>
                </div>
                <h3 id="forum-writing-prompt-title">Um primeiro passo, no seu tempo.</h3>
                <p>Você pode começar com uma pergunta simples e compartilhar só o que fizer sentido para você.</p>
                <ul>
                    <li>O que eu gostaria de entender?</li>
                    <li>Que apoio seria útil agora?</li>
                    <li>O que me ajudaria a sentir mais segurança?</li>
                </ul>
                <?php if ($isAuthenticated): ?>
                    <a href="#topico-titulo">
                        Começar meu tópico
                        <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                    </a>
                <?php else: ?>
                    <a href="<?= url('auth/login') ?>">
                        Entre para participar
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </section>
        </aside>
    </div>

    <!-- Cartões de inspiração são preenchidos pelo controller e apresentados como citações. -->
    <section class="forum-inspiration-section" aria-labelledby="forum-inspiration-title">
        <header class="forum-inspiration-heading">
            <div>
                <p class="forum-eyebrow">Um lembrete gentil</p>
                <h2 id="forum-inspiration-title">Palavras para levar com você</h2>
            </div>
            <p class="forum-inspiration-intro">
                Leia no seu tempo: cada frase é um pequeno convite a cuidar de si.
            </p>
        </header>
        <div class="forum-inspiration-stack" aria-label="Frases para levar com você">
            <?php foreach ($inspirationCards as $index => $card): ?>
                <blockquote class="forum-inspiration-card forum-inspiration-card--<?= e($card['tone']) ?>">
                    <span class="forum-inspiration-glyph" aria-hidden="true">“</span>
                    <div class="forum-inspiration-card-heading">
                        <span class="forum-inspiration-kicker"><?= e($card['kicker']) ?></span>
                        <span class="forum-inspiration-number"><?= sprintf('%02d', $index + 1) ?></span>
                    </div>
                    <p class="forum-inspiration-quote"><?= e($card['quote']) ?></p>
                    <span class="forum-inspiration-footer"><?= e($card['footer']) ?></span>
                </blockquote>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="forum-back-link">
        <a href="<?= url('home/index') ?>"><i class="bi bi-house" aria-hidden="true"></i> Voltar para a página inicial</a>
        <span>Informação, acolhimento e caminhos de apoio.</span>
    </div>
</div>
