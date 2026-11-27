<?php
$communityNotes = [
    'Um novo rosto, uma nova possibilidade de conexão.',
    'Cada pessoa chega com seu próprio tempo e sua própria história.',
    'Às vezes, conhecer alguém começa com um simples olá.',
];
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
