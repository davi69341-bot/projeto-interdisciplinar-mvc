<?php
$isHome = ($title ?? '') === 'entrenós';
$isSignup = !empty($isSignup);
$isLogin = !empty($isLogin);
$isAuthenticated = !empty($isAuthenticated);
$usesHomeTheme = $isHome || $isSignup || $isLogin;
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

    <!-- O Nosso CSS depois do Bootstrap, para poder sobrescrever -->
    <link rel="stylesheet" href="<?= asset('css/estilo.css') ?>">
</head>

<body class="<?= $usesHomeTheme ? 'home-body' : 'bg-light' ?><?= $isSignup ? ' signup-body' : '' ?><?= $isLogin ? ' login-body' : '' ?>">

    <nav class="navbar navbar-expand-lg <?= $usesHomeTheme ? 'home-navbar navbar-light' : 'navbar-dark bg-primary' ?>">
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
                            <a class="nav-link home-nav-active" href="#relatos">Relatos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#comunidade">A comunidade</a>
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
                            <a class="nav-link home-nav-share" href="#contar-relato">+ contar meu relato</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link home-quick-exit" href="https://www.google.com"
                                onclick="window.location.replace(this.href); return false;"
                                title="Sair rapidamente desta página">Saída rápida ×</a>
                        </li>
                    </ul>
                <?php elseif ($isSignup): ?>
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('auth/login') ?>">Já tem conta? Entrar</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link home-quick-exit" href="https://www.google.com"
                                onclick="window.location.replace(this.href); return false;"
                                title="Sair rapidamente desta página">Saída rápida ×</a>
                        </li>
                    </ul>
                <?php elseif ($isLogin): ?>
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('user/create') ?>">Criar conta</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link home-quick-exit" href="https://www.google.com"
                                onclick="window.location.replace(this.href); return false;"
                                title="Sair rapidamente desta página">Saída rápida ×</a>
                        </li>
                    </ul>
                <?php else: ?>
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('user/index') ?>">Usuários</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= url('user/create') ?>">Novo usuário</a>
                        </li>
                        <?php if ($isAuthenticated): ?>
                            <li class="nav-item">
                                <form method="post" action="<?= url('auth/logout') ?>">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <button type="submit" class="nav-link">Sair</button>
                                </form>
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="<?= $isHome ? 'home-main' : ($isSignup ? 'home-main signup-main' : ($isLogin ? 'login-main' : 'container py-4')) ?>">
        <?= $content ?>
    </main>

    <!-- Bootstrap (JS): necessário para o menu do celular -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset('js/app.js') ?>" defer></script>
</body>

</html>