<?php
$profilePhoto = userImageAsset($user['profile_photo'] ?? null, 'img/profile-avatar.svg');
$bannerPhoto = userImageAsset($user['banner_photo'] ?? null, 'img/site/perfil-conversa.jpg');
$profileFrame = $old['profile_frame'] ?? $user['profile_frame'] ?? 'classica';
$frameOptions = [
    'classica' => 'Clássica',
    'rosa' => 'Rosa',
    'dourada' => 'Dourada',
    'oceano' => 'Oceano',
    'lavanda' => 'Lavanda',
];
?>
<section class="profile-edit-page" aria-labelledby="profile-edit-title">
    <header class="profile-edit-heading">
        <a class="profile-edit-back"
            href="<?= $isOwnProfile ? url('user/profile') : url('user/show/' . (int) $user['id']) ?>">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar ao perfil
        </a>
        <p class="profile-edit-eyebrow">
            <?= $isOwnProfile ? 'SEU ESPAÇO, DO SEU JEITO' : 'ADMINISTRAÇÃO DA COMUNIDADE' ?>
        </p>
        <h1 id="profile-edit-title">
            <?= $isOwnProfile ? 'Editar meu perfil' : 'Editar perfil de ' . e($user['name']) ?>
        </h1>
        <p><?= $isOwnProfile
            ? 'Atualize suas informações e personalize as imagens que representam você na comunidade.'
            : 'Atualize as informações e as imagens deste perfil.' ?></p>
    </header>

    <form class="profile-edit-form" method="post"
        action="<?= url('user/update/' . (int) $user['id']) ?>"
        enctype="multipart/form-data" data-validate novalidate>
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <section class="profile-edit-banner-card" aria-labelledby="profile-banner-title">
            <div class="profile-edit-banner-preview">
                <img src="<?= e($bannerPhoto) ?>"
                    alt="" data-profile-preview="banner">
                <div class="profile-edit-banner-overlay">
                    <p class="profile-edit-banner-label">PRÉVIA DO SEU PERFIL</p>
                    <h2 id="profile-banner-title">Uma imagem para dar boas-vindas.</h2>
                </div>
                <span class="profile-edit-avatar-preview" aria-hidden="true">
                    <img src="<?= e($profilePhoto) ?>" alt=""
                        data-profile-preview="profile">
                </span>
            </div>

            <div class="profile-edit-banner-control">
                <div>
                    <label for="banner_photo">Imagem do banner</label>
                    <p>Uma foto horizontal funciona melhor neste espaço.</p>
                </div>
                <input id="banner_photo" name="banner_photo" type="file"
                    class="form-control <?= isset($errors['banner_photo']) ? 'is-invalid' : '' ?>"
                    accept="image/jpeg,image/png,image/webp"
                    data-profile-image-input="banner" aria-describedby="banner-photo-help">
                <div class="invalid-feedback"><?= e($errors['banner_photo'] ?? '') ?></div>
                <small id="banner-photo-help">JPG, PNG ou WebP, até 2 MB.</small>
            </div>
        </section>

        <div class="profile-edit-grid">
            <div class="profile-edit-main-column">
                <section class="profile-edit-card" aria-labelledby="profile-images-title">
                    <div class="profile-edit-card-heading">
                        <span class="profile-edit-icon"><i class="bi bi-images" aria-hidden="true"></i></span>
                        <div>
                            <h2 id="profile-images-title">
                                <?= $isOwnProfile ? 'Sua foto de perfil' : 'Foto de perfil' ?>
                            </h2>
                            <p><?= $isOwnProfile
                                ? 'Escolha uma imagem que ajude a comunidade a reconhecer você.'
                                : 'Escolha uma imagem para este perfil.' ?></p>
                        </div>
                    </div>

                    <div class="profile-edit-avatar-control">
                        <div class="profile-edit-avatar-preview profile-edit-avatar-preview-large profile-frame--<?= e($profileFrame) ?>">
                            <img src="<?= e($profilePhoto) ?>" alt=""
                                data-profile-preview="profile">
                        </div>
                        <div class="profile-edit-file-control">
                            <label for="profile_photo">Foto de perfil</label>
                            <input id="profile_photo" name="profile_photo" type="file"
                                class="form-control <?= isset($errors['profile_photo']) ? 'is-invalid' : '' ?>"
                                accept="image/jpeg,image/png,image/webp"
                                data-profile-image-input="profile" aria-describedby="profile-photo-help">
                            <div class="invalid-feedback"><?= e($errors['profile_photo'] ?? '') ?></div>
                            <small id="profile-photo-help">Prefira uma imagem quadrada. JPG, PNG ou WebP, até 2 MB.</small>
                        </div>
                    </div>

                    <fieldset class="profile-frame-picker">
                        <legend>Moldura da foto</legend>
                        <p>Escolha o acabamento que representa você melhor.</p>
                        <div class="profile-frame-options">
                            <?php foreach ($frameOptions as $frameValue => $frameLabel): ?>
                                <label class="profile-frame-option profile-frame-option--<?= e($frameValue) ?>">
                                    <input type="radio" name="profile_frame"
                                        value="<?= e($frameValue) ?>"
                                        <?= $profileFrame === $frameValue ? 'checked' : '' ?>>
                                    <span class="profile-frame-swatch" aria-hidden="true"></span>
                                    <span><?= e($frameLabel) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <p class="profile-edit-note">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        As imagens serão salvas no seu perfil ao enviar o formulário.
                    </p>
                </section>

                <section class="profile-edit-card" aria-labelledby="profile-details-title">
                    <div class="profile-edit-card-heading">
                        <span class="profile-edit-icon"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                        <div>
                            <h2 id="profile-details-title">Informações pessoais</h2>
                            <p>Mantenha seus dados de conta atualizados.</p>
                        </div>
                    </div>

                    <div class="profile-edit-fields">
                        <div class="profile-edit-field">
                            <label for="name">Nome</label>
                            <input id="name" name="name" type="text" autocomplete="given-name"
                                maxlength="100" required
                                class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                value="<?= e($old['name'] ?? $user['name']) ?>"
                                aria-describedby="name-feedback">
                            <div id="name-feedback" class="invalid-feedback"><?= e($errors['name'] ?? '') ?></div>
                        </div>

                        <div class="profile-edit-field">
                            <label for="last_name">Sobrenome</label>
                            <input id="last_name" name="last_name" type="text" autocomplete="family-name"
                                maxlength="100" required
                                class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>"
                                value="<?= e($old['last_name'] ?? $user['last_name']) ?>"
                                aria-describedby="last-name-feedback">
                            <div id="last-name-feedback" class="invalid-feedback"><?= e($errors['last_name'] ?? '') ?></div>
                        </div>

                        <div class="profile-edit-field profile-edit-field-full">
                            <label for="email">E-mail</label>
                            <input id="email" name="email" type="email" autocomplete="email"
                                maxlength="150" required
                                class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                value="<?= e($old['email'] ?? $user['email']) ?>"
                                aria-describedby="email-feedback">
                            <div id="email-feedback" class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
                        </div>

                        <div class="profile-edit-field profile-edit-field-full">
                            <label for="description">Descrição do perfil</label>
                            <textarea id="description" name="description" rows="4" maxlength="500"
                                class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                                aria-describedby="description-help description-feedback"><?= e($old['description'] ?? $user['description'] ?? '') ?></textarea>
                            <small id="description-help">Conte um pouco sobre você, em até 500 caracteres.</small>
                            <div id="description-feedback" class="invalid-feedback"><?= e($errors['description'] ?? '') ?></div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="profile-edit-side-column" aria-label="Orientações para editar o perfil">
                <section class="profile-edit-tip-card">
                    <span class="profile-edit-tip-icon"><i class="bi bi-heart" aria-hidden="true"></i></span>
                    <p class="profile-edit-eyebrow">COM CARINHO</p>
                    <h2>
                        <?= $isOwnProfile ? 'Você escolhe o que compartilhar.' : 'Atualize as imagens deste perfil.' ?>
                    </h2>
                    <p><?= $isOwnProfile
                        ? 'Use imagens que façam você se sentir confortável. Você pode trocar sua escolha quando quiser.'
                        : 'Escolha imagens adequadas para representar este perfil na comunidade.' ?></p>
                </section>

                <section class="profile-edit-help-card">
                    <h2><i class="bi bi-shield-check" aria-hidden="true"></i> Sobre suas imagens</h2>
                    <p>São aceitos arquivos JPG, PNG ou WebP de até 2 MB cada.</p>
                </section>
            </aside>
        </div>

        <div class="profile-edit-actions">
            <a class="profile-edit-cancel"
                href="<?= $isOwnProfile ? url('user/profile') : url('user/show/' . (int) $user['id']) ?>">Cancelar</a>
            <button class="profile-edit-save" type="submit">
                <i class="bi bi-check2" aria-hidden="true"></i> Salvar dados do perfil
            </button>
        </div>
    </form>
</section>
