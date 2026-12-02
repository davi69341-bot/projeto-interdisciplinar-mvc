<?php
/** Prepara imagens e descrição do perfil público sem expor campos privados. */
$profilePhoto = userImageAsset($user['profile_photo'] ?? null, 'img/profile-avatar.svg');
$bannerPhoto = userImageAsset($user['banner_photo'] ?? null, 'img/site/perfil-conversa.jpg');
$description = trim((string) ($user['description'] ?? ''));
?>
<!-- Perfil da comunidade com controles de gestão e formulário de denúncia quando aplicável. -->
<div class="community-profile-page">
    <a class="community-profile-back" href="<?= url('user/index') ?>">
        <i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar à comunidade
    </a>

    <?php if (!$user['community_visible']): ?>
        <p class="community-profile-private" role="status">
            <i class="bi bi-eye-slash" aria-hidden="true"></i>
            Este perfil está oculto do diretório da comunidade.
        </p>
    <?php endif; ?>

    <article class="community-profile-card">
        <header class="community-profile-cover">
            <img src="<?= e($bannerPhoto) ?>" alt="" aria-hidden="true">
            <span class="community-profile-flower" aria-hidden="true">✿</span>
            <span class="community-profile-cover-label">ENTRENÓS · COMUNIDADE</span>
        </header>

        <div class="community-profile-body">
            <img class="community-profile-avatar profile-frame--<?= e($user['profile_frame'] ?? 'classica') ?>" src="<?= e($profilePhoto) ?>"
                alt="Foto de perfil de <?= e($user['name']) ?>">
            <p class="community-eyebrow">Uma pessoa da nossa rede</p>
            <h1><?= e($user['name']) ?> <?= e($user['last_name']) ?></h1>
            <p class="community-profile-role<?= $user['role'] === 'moderador' ? ' community-profile-role--moderator' : '' ?>">
                <?php if (in_array($user['role'], ['admin', 'moderador'], true)): ?>
                    <i class="bi bi-shield-heart" aria-hidden="true"></i>
                <?php else: ?>
                    <i class="bi bi-flower1" aria-hidden="true"></i>
                <?php endif; ?>
                <?= e($roleLabel) ?>
            </p>

            <div class="community-profile-since">
                <i class="bi bi-calendar-heart" aria-hidden="true"></i>
                <span>Faz parte da comunidade desde <strong><?= e($memberSince) ?></strong></span>
            </div>

            <p class="community-profile-message">
                <?= $description !== ''
                    ? nl2br(e($description))
                    : 'Cada pessoa chega com sua própria história e no seu próprio tempo. Que bom que '
                        . e($user['name']) . ' faz parte desta rede.' ?>
            </p>

            <?php if ($canManageProfile): ?>
                <div class="community-profile-actions">
                    <a class="community-profile-edit" href="<?= url('user/edit/' . (int) $user['id']) ?>">
                        <i class="bi bi-pencil" aria-hidden="true"></i>
                        <?= $isOwnProfile ? 'Editar meu perfil' : 'Editar perfil' ?>
                    </a>
                    <?php if (!$isOwnProfile): ?>
                        <form method="post" action="<?= url('user/destroy/' . (int) $user['id']) ?>"
                            onsubmit="return confirm('Deseja realmente excluir este perfil? Esta ação não pode ser desfeita.');">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <button class="community-profile-delete" type="submit">
                                <i class="bi bi-person-x" aria-hidden="true"></i> Excluir perfil
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </article>

    <?php if ($isAuthenticated && !$isOwnProfile && $user['community_visible']): ?>
        <section id="denunciar-perfil" class="community-profile-report" aria-labelledby="community-profile-report-title">
            <header>
                <h2 id="community-profile-report-title">Denunciar este perfil</h2>
                <p>Selecione o motivo relacionado à foto ou imagem deste perfil.</p>
            </header>

            <?php if (!empty($reportNotice)): ?>
                <p class="community-profile-report-notice community-profile-report-notice--<?= e($reportNotice['type']) ?>"
                    role="status"><?= e($reportNotice['message']) ?></p>
            <?php endif; ?>

            <form method="post" action="<?= url('user/reportProfile/' . (int) $user['id']) ?>">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <label for="community-profile-report-reason">Motivo da denúncia</label>
                <select id="community-profile-report-reason" name="motivo" required>
                    <option value="">Selecione um motivo</option>
                    <?php foreach ($reportReasons as $reason => $label): ?>
                        <option value="<?= e($reason) ?>"><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">
                    <i class="bi bi-flag" aria-hidden="true"></i> Enviar denúncia
                </button>
            </form>
        </section>
    <?php endif; ?>

    <p class="community-profile-footer">
        <i class="bi bi-heart" aria-hidden="true"></i>
        Uma comunidade cresce quando cada pessoa pode escolher como estar presente.
    </p>
</div>
