<?php
/** Define variações do layout e dados compartilhados antes de montar a página. */
$isHome = ($title ?? '') === 'entrenós';
$isSignup = !empty($isSignup);
$isLogin = !empty($isLogin);
$isProfile = !empty($isProfile);
$isForum = !empty($isForumPage) || ($title ?? '') === 'Fórum';
$isCommunity = !empty($isCommunityPage);
$isAbout = ($title ?? '') === 'Sobre nós';
$isCentral = ($title ?? '') === 'Central de acolhimento';
$isNoticias = ($title ?? '') === 'Notícias';
$isSettings = ($title ?? '') === 'Configurações';
$isAdminReports = ($title ?? '') === 'Denúncias';
$isAuthenticated = !empty($isAuthenticated);
$canAccessReports = in_array($headerUser['role'] ?? '', ['moderador', 'admin'], true);
$headerPhoto = userImageAsset($headerUser['profile_photo'] ?? null, 'img/profile-avatar.svg');
$headerName = $headerUser['name'] ?? ($_SESSION['user_name'] ?? '');
$usesHomeTheme = $isHome || $isSignup || $isLogin || $isCentral || $isNoticias || $isAbout;
$ornamentTheme = $isHome ? 'home'
    : ($isAbout ? 'about'
        : ($isCentral ? 'central' : ($isNoticias ? 'noticias' : ($isForum ? 'forum' : ($isCommunity ? 'community' : ($isSignup ? 'signup' : ($isLogin ? 'login' : ($isSettings ? 'settings' : 'account'))))))));
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'entrenós') ?></title>

    <script>
        (function () {
            var themePreference = 'system';
            try {
                var storedPreferences = JSON.parse(
                    window.localStorage.getItem('entrenos.site-preferences') || '{}'
                );
                if (storedPreferences && ['system', 'light', 'dark'].indexOf(storedPreferences.theme) !== -1) {
                    themePreference = storedPreferences.theme;
                }
            } catch (error) {
                console.error('Não foi possível aplicar o tema salvo.', error);
            }

            var prefersDark = typeof window.matchMedia === 'function'
                && window.matchMedia('(prefers-color-scheme: dark)').matches;
            var theme = themePreference === 'system'
                ? (prefersDark ? 'dark' : 'light')
                : themePreference;
            document.documentElement.dataset.theme = theme;
            document.documentElement.dataset.bsTheme = theme;
        })();
    </script>

    <link rel="icon" type="image/png" href="<?= e(asset('img/site/favicon.png')) ?>">

    <!-- Bootstrap 5.3 (CSS) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- O Nosso CSS depois do Bootstrap, para poder sobrescrever -->
    <link rel="stylesheet" href="<?= asset('css/estilo.css') ?>">
</head>

<body class="<?= $isProfile ? 'profile-body' : ($usesHomeTheme ? 'home-body' : ($isForum ? 'forum-body' : ($isCommunity ? 'community-body' : 'bg-light'))) ?><?= $isSignup ? ' signup-body' : '' ?><?= $isLogin ? ' login-body' : '' ?>">
    <a class="skip-link" href="#conteudo-principal">Pular para o conteúdo</a>

    <!-- Cabeçalho global com busca e ações diferentes para pessoas autenticadas. -->
    <nav class="navbar site-header home-navbar navbar-light">
        <div class="home-navbar-container site-header-inner">
            <div class="site-brand-group">
                <button class="site-menu-trigger" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#site-dashboard"
                    aria-controls="site-dashboard" aria-expanded="false" aria-label="Abrir menu">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
                <a class="navbar-brand site-brand" href="<?= url('home/index') ?>" aria-label="entrenós - início">
                    <img class="site-brand-logo" src="<?= e(asset('img/site/logo.png')) ?>"
                        alt="" width="42" height="24">
                    <span class="site-brand-wordmark">entre<span>nós</span></span>
                </a>
            </div>

            <form class="site-search" method="get" action="<?= url('search/index') ?>"
                role="search" aria-label="Busca no site">
                <i class="bi bi-search" aria-hidden="true"></i>
                <label class="visually-hidden" for="header-site-search">Pesquisar no site</label>
                <input id="header-site-search" name="q" type="search" maxlength="80"
                    value="<?= e($searchQuery ?? '') ?>" placeholder="Sua voz importa. Busque inspiração">
                <button type="submit" aria-label="Buscar">
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </button>
            </form>

            <div class="site-header-actions">
                <?php if ($isAuthenticated): ?>
                    <a class="site-profile" href="<?= url('user/profile') ?>"
                        aria-label="Abrir o perfil de <?= e($headerName) ?>">
                        <img class="site-profile-avatar" src="<?= e($headerPhoto) ?>" alt="">
                        <span class="site-profile-copy">
                            <small>Meu perfil</small>
                            <strong><?= e($headerName) ?></strong>
                        </span>
                        <i class="bi bi-chevron-right site-profile-chevron" aria-hidden="true"></i>
                    </a>
                <?php else: ?>
                    <a class="site-auth-link" href="<?= url('auth/login') ?>"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar</a>
                    <a class="site-auth-link site-auth-register" href="<?= url('user/create') ?>"><i class="bi bi-person-plus" aria-hidden="true"></i> Criar conta</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Menu lateral compartilha rotas do site e mostra denúncias apenas a moderação/admin. -->
    <div class="offcanvas offcanvas-start site-dashboard" tabindex="-1" id="site-dashboard"
        aria-labelledby="site-dashboard-title">
        <div class="site-dashboard-header">
            <div>
                <p class="site-dashboard-kicker">ENTRENÓS</p>
                <h2 id="site-dashboard-title">Seu espaço</h2>
            </div>
            <button type="button" class="site-menu-trigger site-dashboard-menu-trigger"
                data-bs-dismiss="offcanvas" aria-controls="site-dashboard"
                aria-expanded="false" aria-label="Fechar menu">
                <span class="site-dashboard-menu-icon" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
        </div>

        <div class="offcanvas-body site-dashboard-body">
            <p class="site-dashboard-label">Navegação</p>
            <nav class="site-dashboard-nav" aria-label="Navegação principal">
                <a class="site-dashboard-link<?= $isHome ? ' is-active' : '' ?>" href="<?= url('home/index') ?>"<?= $isHome ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-house" aria-hidden="true"></i> Início
                </a>
                <a class="site-dashboard-link<?= $isCommunity ? ' is-active' : '' ?>" href="<?= url('user/index') ?>"<?= $isCommunity ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-people" aria-hidden="true"></i> Comunidade
                </a>
                <a class="site-dashboard-link<?= $isForum ? ' is-active' : '' ?>" href="<?= url('forum/index') ?>"<?= $isForum ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-chat-square-heart" aria-hidden="true"></i> Fórum
                </a>
                <?php if ($canAccessReports): ?>
                    <a class="site-dashboard-link<?= $isAdminReports ? ' is-active' : '' ?>" href="<?= url('admin/reports') ?>"<?= $isAdminReports ? ' aria-current="page"' : '' ?>>
                        <i class="bi bi-flag" aria-hidden="true"></i> Denúncias
                    </a>
                <?php endif; ?>
                <a class="site-dashboard-link<?= $isCentral ? ' is-active' : '' ?>" href="<?= url('central/index') ?>"<?= $isCentral ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-heart-pulse" aria-hidden="true"></i> Central de acolhimento
                </a>
                <a class="site-dashboard-link<?= $isNoticias ? ' is-active' : '' ?>" href="<?= url('noticias/index') ?>"<?= $isNoticias ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-newspaper" aria-hidden="true"></i> Notícias
                </a>
                <a class="site-dashboard-link<?= $isAbout ? ' is-active' : '' ?>" href="<?= url('sobre/index') ?>"<?= $isAbout ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-people" aria-hidden="true"></i> Sobre nós
                </a>
                <a class="site-dashboard-link" href="<?= url('home/index#apoio') ?>">
                    <i class="bi bi-telephone" aria-hidden="true"></i> Encontrar apoio
                </a>
                <a class="site-dashboard-link<?= $isSettings ? ' is-active' : '' ?>" href="<?= url('settings/index') ?>"<?= $isSettings ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-gear" aria-hidden="true"></i> Configurações
                </a>
                <?php if ($isCentral): ?>
                    <a class="site-dashboard-link site-dashboard-sub-link" href="<?= url('central/index#direitos') ?>">
                        <i class="bi bi-shield-check" aria-hidden="true"></i> Seus direitos
                    </a>
                    <a class="site-dashboard-link site-dashboard-sub-link" href="<?= url('central/index#atendimento-especializado') ?>">
                        <i class="bi bi-hospital" aria-hidden="true"></i> Atendimento especializado
                    </a>
                <?php endif; ?>
            </nav>

            <div class="site-dashboard-account">
                <p class="site-dashboard-label">Conta</p>
                <?php if ($isAuthenticated): ?>
                    <a class="site-dashboard-user" href="<?= url('user/profile') ?>">
                        <img class="site-dashboard-avatar" src="<?= e($headerPhoto) ?>" alt="">
                        <span><?= e($headerName) ?></span>
                    </a>
                    <form method="post" action="<?= url('auth/logout') ?>">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <button class="site-dashboard-logout" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair da conta</button>
                    </form>
                <?php else: ?>
                    <div class="site-dashboard-auth-actions">
                        <a class="site-dashboard-link" href="<?= url('auth/login') ?>">
                            <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar
                        </a>
                        <a class="site-dashboard-link" href="<?= url('user/create') ?>">
                            <i class="bi bi-person-plus" aria-hidden="true"></i> Criar conta
                        </a>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- A classe principal adapta a largura e o tema à view renderizada. -->
    <main id="conteudo-principal" class="<?= $isAbout ? 'about-main' : ($isProfile ? 'profile-main' : ($isCommunity ? 'community-main' : ($isHome ? 'home-main' : ($isCentral ? 'central-main' : ($isNoticias ? 'noticias-main' : ($isSignup ? 'home-main signup-main' : ($isLogin ? 'login-main' : ($isForum ? 'forum-main' : ($isSettings ? 'settings-main' : 'container py-4'))))))))) ?>">
        <?php if (!$isProfile): ?>
            <div class="site-page-ornaments site-page-ornaments--<?= e($ornamentTheme) ?>" aria-hidden="true">
                <span class="site-page-ornament site-page-ornament-flower site-page-ornament-flower--primary"></span>
                <span class="site-page-ornament site-page-ornament-branch"></span>
                <span class="site-page-ornament site-page-ornament-glow"></span>
                <span class="site-page-ornament site-page-ornament-flower site-page-ornament-flower--two"></span>
                <span class="site-page-ornament site-page-ornament-flower site-page-ornament-flower--three"></span>
                <span class="site-page-ornament site-page-ornament-flower site-page-ornament-flower--four"></span>
                <span class="site-page-ornament site-page-ornament-flower site-page-ornament-flower--five"></span>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <!-- Rodapé global reúne navegação, canais de apoio e aviso de uso do site. -->
    <footer class="home-footer">
        <div class="footer-main">
            <div class="footer-about">
                <a class="footer-brand" href="<?= url('home/index') ?>">entre<span>nós</span></a>
                <p>Informação, acolhimento e caminhos de apoio para mulheres. Um projeto feito para aproximar conversas e fortalecer redes.</p>
                <span class="footer-project">Projeto Interdisciplinar · IF Baiano, Campus Guanambi</span>
            </div>
            <div class="footer-links">
                <h2>Explore</h2>
                <a href="<?= url('home/index') ?>">Página inicial</a>
                <a href="<?= url('noticias/index') ?>">Notícias e atualizações</a>
                <a href="<?= url('home/index#feminicidio') ?>">Entenda o feminicídio</a>
                <a href="<?= url('forum/index') ?>">Acessar o fórum</a>
                <a href="<?= url('sobre/index') ?>">Sobre nós</a>
                <a href="<?= url('home/index#sobre') ?>">Nossos princípios</a>
                <a href="<?= url('home/index#duvidas') ?>">Perguntas frequentes</a>
            </div>
            <div class="footer-links footer-support-links">
                <h2>Precisa de apoio?</h2>
                <a href="tel:180">Ligue 180 · Central da Mulher</a>
                <a href="tel:190">Ligue 190 · Emergência</a>
                <a href="https://www.gov.br/mulheres/pt-br/ligue180"><i class="bi bi-link-45deg" aria-hidden="true"></i> Informações oficiais do Ligue 180</a>
                <a href="https://www.planalto.gov.br/ccivil_03/_ato2023-2026/2024/lei/l14994.htm"><i class="bi bi-link-45deg" aria-hidden="true"></i> Lei 14.994/2024</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?= date('Y') ?> entrenós · Projeto acadêmico</span>
            <span>Este site não substitui serviços profissionais ou de emergência.</span>
            <a class="footer-top-link" href="#conteudo-principal"><i class="bi bi-arrow-up" aria-hidden="true"></i> Voltar ao início</a>
        </div>
    </footer>

    <!-- Bootstrap (JS): necessário para o menu do celular -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset('js/app.js') ?>" defer></script>
</body>

</html>