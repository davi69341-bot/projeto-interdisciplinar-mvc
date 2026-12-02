<?php
/** Prepara imagens e descrição para compor o perfil da pessoa autenticada. */
$profilePhoto = userImageAsset($user['profile_photo'] ?? null, 'img/profile-avatar.svg');
$bannerPhoto = userImageAsset($user['banner_photo'] ?? null, 'img/site/perfil-conversa.jpg');
$description = trim((string) ($user['description'] ?? ''));
?>
<!-- Perfil próprio com informações da conta, atalhos comunitários e apoio. -->
<section class="profile-page" aria-labelledby="profile-name">
    <div class="profile-flora" aria-hidden="true">
        <img class="profile-flower profile-flower-left" src="<?= asset('img/profile-flower.svg') ?>" alt="">
        <img class="profile-flower profile-flower-right" src="<?= asset('img/profile-flower.svg') ?>" alt="">
    </div>

    <header class="profile-cover">
        <img class="profile-cover-photo" src="<?= e($bannerPhoto) ?>" alt="" aria-hidden="true">
        <img class="profile-cover-flower" src="<?= asset('img/profile-flower.svg') ?>" alt="" aria-hidden="true">
        <div class="profile-cover-inner">
            <p class="profile-cover-eyebrow">ENTRENÓS · UM ESPAÇO DE ACOLHIMENTO</p>
            <p class="profile-cover-message">Florescer também é seguir no próprio tempo.</p>
        </div>
    </header>

    <div class="profile-shell">
        <header class="profile-identity">
            <div class="profile-avatar profile-frame--<?= e($user['profile_frame'] ?? 'classica') ?>">
                <img src="<?= e($profilePhoto) ?>" alt="Foto de perfil de <?= e($user['name']) ?>">
            </div>

            <div class="profile-identity-copy">
                <p class="profile-eyebrow">MEU PERFIL</p>
                <h1 id="profile-name"><?= e($user['name']) ?> <?= e($user['last_name']) ?></h1>
            </div>

            <div class="profile-identity-actions">
                <a class="profile-action profile-action-primary" href="<?= url('user/edit/' . (int) $user['id']) ?>">
                    <i class="bi bi-pencil" aria-hidden="true"></i> Editar perfil
                </a>
                <a class="profile-action profile-action-secondary" href="<?= url('forum/index') ?>">
                    <i class="bi bi-chat-heart" aria-hidden="true"></i> Ir ao fórum
                </a>
                <form method="post" action="<?= url('user/destroy/' . (int) $user['id']) ?>"
                    onsubmit="return confirm('Excluir sua conta permanentemente? Seus dados serão removidos e você será redirecionado para o cadastro. Esta ação não pode ser desfeita.');">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <button class="profile-action profile-action-danger" type="submit">
                        <i class="bi bi-person-x" aria-hidden="true"></i> Excluir perfil
                    </button>
                </form>
            </div>
        </header>

        <div class="profile-content-grid">
            <section class="profile-card" aria-labelledby="profile-details-title">
                <div class="profile-card-heading">
                    <span class="profile-card-icon"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="profile-details-title">Informações da conta</h2>
                        <p>Seus dados básicos, em um só lugar.</p>
                    </div>
                </div>

                <dl class="profile-details">
                    <div class="profile-detail">
                        <dt><i class="bi bi-person" aria-hidden="true"></i> Nome completo</dt>
                        <dd><?= e($user['name']) ?> <?= e($user['last_name']) ?></dd>
                    </div>
                    <div class="profile-detail">
                        <dt><i class="bi bi-envelope" aria-hidden="true"></i> E-mail</dt>
                        <dd><a href="mailto:<?= e($user['email']) ?>"><?= e($user['email']) ?></a></dd>
                    </div>
                    <div class="profile-detail">
                        <dt><i class="bi bi-chat-left-text" aria-hidden="true"></i> Sobre mim</dt>
                        <dd class="profile-description"><?= $description !== ''
                            ? nl2br(e($description))
                            : 'Ainda não há uma descrição no perfil.' ?></dd>
                    </div>
                    <div class="profile-detail">
                        <dt><i class="bi bi-calendar-heart" aria-hidden="true"></i> Na comunidade desde</dt>
                        <dd><?= e($memberSince) ?></dd>
                    </div>
                    <div class="profile-detail">
                        <dt><i class="bi bi-flower2" aria-hidden="true"></i> Participação</dt>
                        <dd class="<?= $user['role'] === 'moderador' ? 'profile-detail-role--moderator' : '' ?>"><?= e($roleLabel) ?></dd>
                    </div>
                </dl>
            </section>

            <aside class="profile-side-column" aria-label="Atalhos e acolhimento">
                <section class="profile-card profile-community-card" aria-labelledby="profile-community-title">
                    <span class="profile-card-icon"><i class="bi bi-chat-square-heart" aria-hidden="true"></i></span>
                    <h2 id="profile-community-title">Sua comunidade</h2>
                    <p>Encontre conversas, compartilhe experiências e acolha outras mulheres no seu ritmo.</p>
                    <a class="profile-text-link" href="<?= url('forum/index') ?>">
                        Conhecer o fórum <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </section>

                <section class="profile-card profile-support-card" aria-labelledby="profile-support-title">
                    <i class="bi bi-heart profile-support-icon" aria-hidden="true"></i>
                    <h2 id="profile-support-title">Um lembrete para você</h2>
                    <p>Este espaço é seu. Compartilhe apenas aquilo que se sentir confortável em dividir.</p>
                    <a class="profile-text-link" href="<?= url('central/index') ?>">
                        Encontrar acolhimento <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </section>
            </aside>
        </div>
    </div>
</section>
