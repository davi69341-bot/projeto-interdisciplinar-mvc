<?php
$communityNotes = [
    'Um novo rosto, uma nova possibilidade de conexão.',
    'Cada pessoa chega com seu próprio tempo e sua própria história.',
    'Às vezes, conhecer alguém começa com um simples olá.',
];
$chatUnreadCount = array_sum(array_map(
    static function (array $contact): int {
        return (int) $contact['unread_count'];
    },
    $chatContacts
));
?>
<div class="community-page">
    <section class="community-hero" aria-labelledby="community-title">
        <div class="community-hero-copy">
            <p class="community-eyebrow"><span aria-hidden="true">✳</span> Gente que faz a rede</p>
            <h1 id="community-title">Toda comunidade começa quando a gente se <em>encontra.</em></h1>
            <p class="community-intro">
                Conheça as pessoas que escolheram fazer parte deste espaço.
                Não é preciso ter publicado nada para estar aqui.
            </p>
            <div class="community-hero-stats">
                <span class="community-stat-number"><?= (int) $visibleMemberCount ?></span>
                <span><?= (int) $visibleMemberCount === 1 ? 'perfil aberto a conexões' : 'perfis abertos a conexões' ?></span>
            </div>
        </div>

        <div class="community-hero-art" aria-hidden="true">
            <span class="community-orbit community-orbit-one"></span>
            <span class="community-orbit community-orbit-two"></span>
            <span class="community-art-seed community-art-seed-one">✳</span>
            <span class="community-art-seed community-art-seed-two">✿</span>
            <div class="community-art-note">
                <span>UM LUGAR PARA</span>
                <strong>se descobrir<br>em comunidade</strong>
                <span class="community-art-heart">♡</span>
            </div>
        </div>
    </section>

    <section class="community-chat-widget" id="community-chat" aria-label="Bate-papo da comunidade">
        <div class="community-chat-panel" id="community-chat-panel" hidden>
            <header class="community-chat-heading">
                <div>
                    <h2 id="community-chat-title"><i class="bi bi-chat-dots" aria-hidden="true"></i> Bate-papo</h2>
                    <p>Mensagens privadas da comunidade</p>
                </div>
                <button class="community-chat-close" type="button" data-community-chat-close
                    aria-label="Recolher bate-papo">
                    <i class="bi bi-dash-lg" aria-hidden="true"></i>
                </button>
            </header>

            <?php if (!empty($chatNotice)): ?>
                <p class="community-chat-notice community-chat-notice--<?= e($chatNotice['type']) ?>" role="status">
                    <?= e($chatNotice['message']) ?>
                </p>
            <?php endif; ?>

            <div class="community-chat-body">
                <aside class="community-chat-sidebar" aria-label="Pessoas para conversar">
                    <label class="community-chat-search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <span class="visually-hidden">Pesquisar pessoas</span>
                        <input type="search" maxlength="100" placeholder="Pesquisar pessoas"
                            data-community-contact-search>
                    </label>

                    <nav class="community-chat-contacts" aria-label="Conversas e pessoas da comunidade">
                        <?php foreach ($chatContacts as $chatPerson): ?>
                            <?php
                            $chatPersonId = (int) $chatPerson['id'];
                            $chatPersonName = $chatPerson['name'] . ' ' . $chatPerson['last_name'];
                            $chatAvatar = userImageAsset($chatPerson['profile_photo'] ?? null, 'img/profile-avatar.svg');
                            $lastMessage = trim((string) ($chatPerson['last_message'] ?? ''));
                            $contactUrl = url('user/index?conversa=' . $chatPersonId . '#community-chat');
                            ?>
                            <a class="community-chat-contact<?= $chatContactId === $chatPersonId ? ' is-active' : '' ?>"
                                href="<?= e($contactUrl) ?>" data-community-chat-contact
                                data-contact-name="<?= e($chatPersonName) ?>">
                                <img src="<?= e($chatAvatar) ?>" alt="" class="community-chat-avatar">
                                <span class="community-chat-contact-copy">
                                    <strong><?= e($chatPersonName) ?></strong>
                                    <small><?= e($lastMessage !== '' ? $lastMessage : 'Iniciar uma conversa') ?></small>
                                </span>
                                <?php if ((int) $chatPerson['unread_count'] > 0): ?>
                                    <span class="community-chat-unread" aria-label="<?= (int) $chatPerson['unread_count'] ?> mensagens não lidas">
                                        <?= (int) $chatPerson['unread_count'] ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                        <p class="community-chat-no-contacts"<?= $chatContacts ? ' hidden' : '' ?>>
                            Ainda não há outros perfis visíveis para conversar.
                        </p>
                        <p class="community-chat-no-results" hidden>Nenhuma pessoa encontrada.</p>
                    </nav>
                </aside>

                <div class="community-chat-conversation">
                    <?php if ($chatContact): ?>
                        <?php
                        $activeChatAvatar = userImageAsset(
                            $chatContact['profile_photo'] ?? null,
                            'img/profile-avatar.svg'
                        );
                        ?>
                        <header class="community-chat-conversation-header">
                            <img src="<?= e($activeChatAvatar) ?>" alt="" class="community-chat-avatar">
                            <div>
                                <h3><?= e($chatContact['name']) ?> <?= e($chatContact['last_name']) ?></h3>
                                <span>Conversa privada</span>
                            </div>
                            <a href="<?= url('user/show/' . (int) $chatContact['id']) ?>"
                                aria-label="Ver perfil de <?= e($chatContact['name']) ?>">
                                <i class="bi bi-person" aria-hidden="true"></i>
                                <span>Perfil</span>
                            </a>
                        </header>

                        <div class="community-chat-messages" role="log" aria-label="Mensagens da conversa" aria-live="polite">
                            <?php if (!$chatMessages): ?>
                                <p class="community-chat-empty-thread">
                                    Ainda não há mensagens. Você pode começar com um olá.
                                </p>
                            <?php else: ?>
                                <?php foreach ($chatMessages as $chatMessage): ?>
                                    <?php $isOwnMessage = (int) $chatMessage['sender_id'] === $viewerId; ?>
                                    <article class="community-chat-bubble<?= $isOwnMessage ? ' is-own' : '' ?>">
                                        <p><?= e($chatMessage['body']) ?></p>
                                        <time datetime="<?= e(date(DATE_ATOM, strtotime($chatMessage['created_at']))) ?>">
                                            <?= e(date('d/m H:i', strtotime($chatMessage['created_at']))) ?>
                                        </time>
                                    </article>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <form class="community-chat-compose" method="post" action="<?= url('user/sendMessage') ?>">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="recipient_id" value="<?= (int) $chatContact['id'] ?>">
                            <label class="visually-hidden" for="community-chat-message">Escreva sua mensagem</label>
                            <textarea id="community-chat-message" name="message" rows="2" maxlength="2000"
                                placeholder="Escreva uma mensagem..." required></textarea>
                            <button type="submit" aria-label="Enviar mensagem">
                                <i class="bi bi-send" aria-hidden="true"></i>
                                <span>Enviar</span>
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="community-chat-welcome">
                            <span><i class="bi bi-chat-heart" aria-hidden="true"></i></span>
                            <h3>Uma conversa pode começar com um olá.</h3>
                            <p>Escolha uma pessoa na lista para abrir uma conversa privada.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <button class="community-chat-launcher" type="button" data-community-chat-toggle
            aria-expanded="false" aria-controls="community-chat-panel">
            <i class="bi bi-chat-dots" aria-hidden="true"></i>
            <span>Bate-papo</span>
            <?php if ($chatUnreadCount > 0): ?>
                <span class="community-chat-launcher-unread" aria-label="<?= $chatUnreadCount ?> mensagens não lidas">
                    <?= $chatUnreadCount ?>
                </span>
            <?php endif; ?>
            <i class="bi bi-chevron-up community-chat-launcher-chevron" aria-hidden="true"></i>
        </button>
    </section>

    <section class="community-discovery" aria-labelledby="discover-title">
        <header class="community-section-heading">
            <div>
                <p class="community-eyebrow">Pequenos encontros, grandes redes</p>
                <h2 id="discover-title">Rostos da comunidade</h2>
                <p>Encontre um perfil que desperte sua curiosidade e conheça um pouco mais.</p>
            </div>
            <span class="community-result-count">
                <?= count($users) ?> <?= count($users) === 1 ? 'perfil encontrado' : 'perfis encontrados' ?>
            </span>
        </header>

        <div class="community-discovery-toolbar">
            <form class="community-search" method="get" action="<?= url('user/index') ?>" role="search">
                <label class="visually-hidden" for="community-search">Buscar pessoas pelo nome ou descrição</label>
                <i class="bi bi-search" aria-hidden="true"></i>
                <input id="community-search" name="busca" type="search" maxlength="80"
                    value="<?= e($search) ?>" placeholder="Buscar por nome ou descrição">
                <button type="submit">Encontrar</button>
            </form>

            <a class="community-privacy-link" href="<?= url('settings/index') ?>">
                <i class="bi bi-eye" aria-hidden="true"></i>
                Você escolhe se aparece aqui
            </a>
        </div>

        <?php if ($users): ?>
            <div class="community-member-grid">
                <?php foreach ($users as $index => $member): ?>
                    <?php
                    $avatar = userImageAsset($member['profile_photo'] ?? null, 'img/profile-avatar.svg');
                    $description = trim((string) ($member['description'] ?? ''));
                    $note = $description !== ''
                        ? mb_substr($description, 0, 100, 'UTF-8')
                            . (mb_strlen($description, 'UTF-8') > 100 ? '...' : '')
                        : $communityNotes[$index % count($communityNotes)];
                    ?>
                    <article class="community-member-card">
                        <div class="community-member-cover<?= !empty($member['banner_photo']) ? ' has-photo' : '' ?>">
                            <?php if (!empty($member['banner_photo'])): ?>
                                <img src="<?= e(asset($member['banner_photo'])) ?>" alt="" aria-hidden="true">
                            <?php endif; ?>
                            <span class="community-member-spark" aria-hidden="true">✳</span>
                            <?php if (in_array($member['role'], ['admin', 'moderador'], true)): ?>
                                <span class="community-member-role">
                                    <i class="bi bi-shield-heart" aria-hidden="true"></i>
                                    <?= $member['role'] === 'admin' ? 'Administração' : 'Moderação' ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="community-member-content">
                            <a class="community-member-avatar" href="<?= url('user/show/' . (int) $member['id']) ?>"
                                aria-label="Conhecer o perfil de <?= e($member['name'] . ' ' . $member['last_name']) ?>">
                                <img src="<?= e($avatar) ?>" alt="">
                            </a>
                            <h3>
                                <a href="<?= url('user/show/' . (int) $member['id']) ?>">
                                    <?= e($member['name']) ?> <?= e($member['last_name']) ?>
                                </a>
                            </h3>
                            <?php if (!empty($member['is_demo'])): ?>
                                <span class="community-demo-badge">Perfil fictício de demonstração</span>
                            <?php endif; ?>
                            <p class="community-member-note"><?= e($note) ?></p>
                            <p class="community-member-date">
                                <i class="bi bi-flower1" aria-hidden="true"></i>
                                Na comunidade desde <?= e(date('d/m/Y', strtotime($member['registered_at']))) ?>
                            </p>
                            <a class="community-member-link" href="<?= url('user/show/' . (int) $member['id']) ?>">
                                Conhecer perfil <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                            <?php if ((int) $member['id'] !== $viewerId): ?>
                                <a class="community-member-message"
                                    href="<?= url('user/index?conversa=' . (int) $member['id'] . '#community-chat') ?>">
                                    <i class="bi bi-chat-dots" aria-hidden="true"></i> Mandar mensagem
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="community-empty">
                <span aria-hidden="true">♡</span>
                <h3><?= $search !== '' ? 'Ainda não encontramos esse nome.' : 'Por enquanto, este espaço está quietinho.' ?></h3>
                <p>
                    <?= $search !== ''
                        ? 'Tente outra busca ou veja todos os perfis disponíveis.'
                        : 'Novos perfis aparecem aqui quando as pessoas escolhem participar do diretório.' ?>
                </p>
                <?php if ($search !== ''): ?>
                    <a href="<?= url('user/index') ?>">Ver todos os perfis</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="community-privacy-note" aria-label="Privacidade dos perfis">
        <span class="community-privacy-icon"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
        <div>
            <h2>Você continua no controle.</h2>
            <p>Seu perfil só aparece aqui se a opção estiver ativada nas configurações. A comunidade pode conhecer seu perfil, mas apenas você e a equipe autorizada podem alterá-lo.</p>
        </div>
        <a href="<?= url('settings/index') ?>">Configurar privacidade <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </section>
</div>
