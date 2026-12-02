<!-- Resultados de busca de tópicos e, para pessoas autenticadas, perfis da comunidade. -->
<section class="site-search-page" aria-labelledby="site-search-title">
    <header class="site-search-page-heading">
        <p>ENTRENÓS · BUSCA</p>
        <h1 id="site-search-title">Encontre conversas e pessoas</h1>
        <span>Busque por temas do fórum e perfis da comunidade.</span>
    </header>

    <form class="site-search site-search-page-form" method="get" action="<?= url('search/index') ?>" role="search">
        <i class="bi bi-search" aria-hidden="true"></i>
        <label class="visually-hidden" for="site-search-query">Pesquisar no site</label>
        <input id="site-search-query" name="q" type="search" maxlength="80"
            value="<?= e($searchQuery) ?>" placeholder="Sua voz importa. Busque inspiração">
        <button type="submit" aria-label="Buscar">
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <?php if ($searchQuery === ''): ?>
        <p class="site-search-empty">Digite um nome, assunto ou palavra para começar.</p>
    <?php else: ?>
        <div class="site-search-results">
            <section class="site-search-section" aria-labelledby="site-search-topics-title">
                <header>
                    <h2 id="site-search-topics-title">Conversas do fórum</h2>
                    <span><?= count($topics) ?></span>
                </header>
                <?php if ($topics): ?>
                    <div class="site-search-result-list">
                        <?php foreach ($topics as $topic): ?>
                            <?php
                            $snippet = trim((string) $topic['body']);
                            $snippet = mb_substr($snippet, 0, 220, 'UTF-8')
                                . (mb_strlen((string) $topic['body'], 'UTF-8') > 220 ? '...' : '');
                            ?>
                            <a class="site-search-topic-result"
                                href="<?= url('forum/topic/' . (int) $topic['id']) ?>">
                                <span><?= e($topic['category_name']) ?></span>
                                <h3><?= e($topic['title']) ?></h3>
                                <p><?= e($snippet) ?></p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="site-search-empty">Nenhuma conversa encontrada para essa busca.</p>
                <?php endif; ?>
            </section>

            <section class="site-search-section" aria-labelledby="site-search-users-title">
                <header>
                    <h2 id="site-search-users-title">Perfis da comunidade</h2>
                    <?php if ($canSearchProfiles): ?>
                        <span><?= count($users) ?></span>
                    <?php endif; ?>
                </header>
                <?php if (!$canSearchProfiles): ?>
                    <p class="site-search-signin">
                        <a href="<?= url('auth/login') ?>">Entre na sua conta</a>
                        para buscar perfis da comunidade.
                    </p>
                <?php elseif ($users): ?>
                    <div class="site-search-result-list">
                        <?php foreach ($users as $user): ?>
                            <?php
                            $avatar = userImageAsset($user['profile_photo'] ?? null, 'img/profile-avatar.svg');
                            $description = trim((string) ($user['description'] ?? ''));
                            ?>
                            <a class="site-search-user-result"
                                href="<?= url('user/show/' . (int) $user['id']) ?>">
                                <img src="<?= e($avatar) ?>" alt="">
                                <span>
                                    <strong><?= e($user['name']) ?> <?= e($user['last_name']) ?></strong>
                                    <small><?= e($description !== '' ? $description : 'Conheça este perfil da comunidade.') ?></small>
                                </span>
                                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="site-search-empty">Nenhum perfil encontrado para essa busca.</p>
                <?php endif; ?>
            </section>
        </div>
    <?php endif; ?>
</section>
