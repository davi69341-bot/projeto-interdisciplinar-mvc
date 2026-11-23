<?php
$isHome = ($title ?? '') === 'entrenós';
$isSignup = !empty($isSignup);
$isLogin = !empty($isLogin);
$isForum = ($title ?? '') === 'Fórum';
$isCentral = ($title ?? '') === 'Central de acolhimento';
$isAuthenticated = !empty($isAuthenticated);
$usesHomeTheme = $isHome || $isSignup || $isLogin || $isCentral;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'entrenós') ?></title>

    <link rel="icon" href="<?= asset('img/logo.png') ?>">

    <!-- Bootstrap 5.3 (CSS) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- O Nosso CSS depois do Bootstrap, para poder sobrescrever -->
    <link rel="stylesheet" href="<?= asset('css/estilo.css') ?>">
</head>

<body class="<?= $usesHomeTheme ? 'home-body' : ($isForum ? 'forum-body' : 'bg-light') ?><?= $isSignup ? ' signup-body' : '' ?><?= $isLogin ? ' login-body' : '' ?>">
    <a class="skip-link" href="#conteudo-principal">Pular para o conteúdo</a>

    <nav class="navbar navbar-expand-lg <?= $usesHomeTheme ? 'home-navbar navbar-light' : ($isForum ? 'forum-navbar navbar-light' : 'navbar-dark bg-primary') ?>">
        <div class="<?= $usesHomeTheme ? 'home-navbar-container' : 'container' ?>">
            <a class="navbar-brand" href="<?= url('home/index') ?>">entre<span>nós</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menu" aria-controls="menu" aria-expanded="false"
                aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <?php if ($isHome): ?>
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link home-nav-active" href="<?= url('home/index') ?>"><i class="bi bi-house" aria-hidden="true"></i> Início</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('user/index') ?>"><i class="bi bi-people" aria-hidden="true"></i> Comunidade</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('forum/index') ?>"><i class="bi bi-chat-square-heart" aria-hidden="true"></i> Fórum</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('central/index') ?>"><i class="bi bi-heart-pulse" aria-hidden="true"></i> Central de acolhimento</a>
                        </li>
                        <li class="nav-item home-nav-search-item">
                            <div class="home-nav-search" role="search" aria-label="Busca no site">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="search" placeholder="Buscar (em breve)" aria-label="Busca, ainda não disponível" disabled>
                            </div>
                        </li>
                        <?php if ($isAuthenticated): ?>
                            <li class="nav-item">
                                <span class="nav-link">Olá, <?= e($_SESSION['user_name'] ?? '') ?></span>
                            </li>
                            <li class="nav-item">
                                <form method="post" action="<?= url('auth/logout') ?>">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <button type="submit" class="nav-link home-quick-exit">Sair</button>
                                </form>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link home-nav-login" href="<?= url('auth/login') ?>">Entrar</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link home-nav-register" href="<?= url('user/create') ?>">Criar conta</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link home-quick-exit" href="https://www.google.com"
                                onclick="window.location.replace(this.href); return false;"
                                aria-label="Sair rapidamente desta página" title="Sair rapidamente desta página"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Saída rápida</a>
                        </li>
                    </ul>
                <?php elseif ($isForum): ?>
                    <ul class="navbar-nav me-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('home/index') ?>"><i class="bi bi-house" aria-hidden="true"></i> Início</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('user/index') ?>"><i class="bi bi-people" aria-hidden="true"></i> Comunidade</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link forum-nav-active" href="<?= url('forum/index') ?>" aria-current="page"><i class="bi bi-chat-square-heart" aria-hidden="true"></i> Fórum</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('central/index') ?>"><i class="bi bi-heart-pulse" aria-hidden="true"></i> Central de acolhimento</a>
                        </li>
                        <li class="nav-item home-nav-search-item">
                            <div class="home-nav-search" role="search" aria-label="Busca no site">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="search" placeholder="Buscar (em breve)" aria-label="Busca, ainda não disponível" disabled>
                            </div>
                        </li>
                        <?php if ($isAuthenticated): ?>
                            <li class="nav-item">
                                <form method="post" action="<?= url('auth/logout') ?>">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <button type="submit" class="nav-link"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair</button>
                                </form>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= url('auth/login') ?>"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= url('user/create') ?>"><i class="bi bi-person-plus" aria-hidden="true"></i> Criar conta</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php elseif ($isCentral): ?>
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('home/index') ?>"><i class="bi bi-house" aria-hidden="true"></i> Página inicial</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link home-nav-active" href="<?= url('central/index') ?>" aria-current="page"><i class="bi bi-heart-pulse" aria-hidden="true"></i> Central de acolhimento</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('central/index#direitos') ?>"><i class="bi bi-shield-check" aria-hidden="true"></i> Seus direitos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('central/index#atendimento-especializado') ?>"><i class="bi bi-hospital" aria-hidden="true"></i> Atendimento especializado</a>
                        </li>
                        <li class="nav-item home-nav-search-item">
                            <div class="home-nav-search" role="search" aria-label="Busca no site">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="search" placeholder="Buscar (em breve)" aria-label="Busca, ainda não disponível" disabled>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link home-quick-exit" href="https://www.google.com"
                                onclick="window.location.replace(this.href); return false;"
                                aria-label="Sair rapidamente desta página" title="Saída rápida; isso não apaga o histórico do navegador"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Saída rápida</a>
                        </li>
                    </ul>
                <?php elseif ($isSignup): ?>
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('auth/login') ?>"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Já tem conta? Entrar</a>
                        </li>
                        <li class="nav-item home-nav-search-item">
                            <div class="home-nav-search" role="search" aria-label="Busca no site">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="search" placeholder="Buscar (em breve)" aria-label="Busca, ainda não disponível" disabled>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link home-quick-exit" href="https://www.google.com"
                                onclick="window.location.replace(this.href); return false;"
                                aria-label="Sair rapidamente desta página" title="Sair rapidamente desta página"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Saída rápida</a>
                        </li>
                    </ul>
                <?php elseif ($isLogin): ?>
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('user/create') ?>"><i class="bi bi-person-plus" aria-hidden="true"></i> Criar conta</a>
                        </li>
                        <li class="nav-item home-nav-search-item">
                            <div class="home-nav-search" role="search" aria-label="Busca no site">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="search" placeholder="Buscar (em breve)" aria-label="Busca, ainda não disponível" disabled>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link home-quick-exit" href="https://www.google.com"
                                onclick="window.location.replace(this.href); return false;"
                                aria-label="Sair rapidamente desta página" title="Sair rapidamente desta página"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Saída rápida</a>
                        </li>
                    </ul>
                <?php else: ?>
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('forum/index') ?>"><i class="bi bi-chat-square-heart" aria-hidden="true"></i> Fórum</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('user/index') ?>"><i class="bi bi-people" aria-hidden="true"></i> Comunidade</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('user/create') ?>"><i class="bi bi-person-plus" aria-hidden="true"></i> Novo usuário</a>
                        </li>
                        <li class="nav-item home-nav-search-item">
                            <div class="home-nav-search" role="search" aria-label="Busca no site">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input type="search" placeholder="Buscar (em breve)" aria-label="Busca, ainda não disponível" disabled>
                            </div>
                        </li>
                        <?php if ($isAuthenticated): ?>
                            <li class="nav-item">
                                <form method="post" action="<?= url('auth/logout') ?>">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <button type="submit" class="nav-link"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair</button>
                                </form>
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main id="conteudo-principal" class="<?= $isHome ? 'home-main' : ($isCentral ? 'central-main' : ($isSignup ? 'home-main signup-main' : ($isLogin ? 'login-main' : ($isForum ? 'forum-main' : 'container py-4')))) ?>">
        <?= $content ?>
    </main>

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
                <a href="<?= url('home/index#feminicidio') ?>">Entenda o feminicídio</a>
                <a href="<?= url('home/index#forum') ?>">Sobre o futuro fórum</a>
                <a href="<?= url('home/index#sobre') ?>">Nossos princípios</a>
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