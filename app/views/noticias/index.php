<?php
/** Calcula a quantidade para o cabeçalho antes de renderizar a lista do feed. */
$totalNoticias = isset($noticias) && is_array($noticias) ? count($noticias) : 0;
?>
<!-- Feed externo de notícias, com estados de conteúdo disponível e vazio. -->
<section class="noticias-container" aria-labelledby="noticias-titulo">
    <header class="noticias-hero">
        <div class="noticias-hero-copy">
            <p class="noticias-tag">
                <i class="bi bi-broadcast-pin" aria-hidden="true"></i>
                Radar de informação
            </p>
            <h1 class="noticias-titulo" id="noticias-titulo">
                Informação para <span>entender e transformar.</span>
            </h1>
            <p class="noticias-subtitulo">
                Acompanhe notícias sobre direitos das mulheres, políticas públicas e enfrentamento à violência.
                Contexto confiável para ampliar a conversa e fortalecer escolhas.
            </p>
            <div class="noticias-meta">
                <span class="noticias-meta-atualizacao">
                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                    Atualizado em <strong><?= e($ultimaAtualizacao ?? 'Não informado') ?></strong>
                </span>
                <?php if ($totalNoticias > 0): ?>
                    <span class="noticias-meta-contagem">
                        <i class="bi bi-newspaper" aria-hidden="true"></i>
                        <?= $totalNoticias ?> <?= $totalNoticias === 1 ? 'matéria' : 'matérias' ?> nesta seleção
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <aside class="noticias-hero-note" aria-label="Informação e acolhimento">
            <span class="noticias-hero-note-icon" aria-hidden="true">
                <i class="bi bi-heart-pulse"></i>
            </span>
            <p class="noticias-hero-note-label">Informação com cuidado</p>
            <p class="noticias-hero-note-text">
                As notícias informam. O acolhimento e os serviços especializados podem ajudar nos próximos passos.
            </p>
            <a class="noticias-hero-note-link" href="<?= url('central/index') ?>">
                Conheça caminhos de apoio
                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
        </aside>
    </header>

    <section class="noticias-feed" aria-labelledby="noticias-feed-titulo">
        <div class="noticias-feed-cabecalho">
            <div>
                <span class="noticias-feed-kicker">Acompanhe os acontecimentos</span>
                <h2 id="noticias-feed-titulo">Últimas notícias</h2>
            </div>
            <button type="button" onclick="window.location.reload()" class="btn-atualizar" title="Verificar atualizações">
                <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
                Atualizar notícias
            </button>
        </div>

        <?php if (!empty($erroNoticias)): ?>
            <div class="noticias-vazio noticias-vazio-erro" role="alert">
                <span class="noticias-vazio-icone" aria-hidden="true"><i class="bi bi-wifi-off"></i></span>
                <h3>Não foi possível atualizar o radar</h3>
                <p><?= e($erroNoticias) ?></p>
            </div>
        <?php elseif (empty($noticias)): ?>
            <div class="noticias-vazio" role="status">
                <span class="noticias-vazio-icone" aria-hidden="true"><i class="bi bi-newspaper"></i></span>
                <h3>Nenhuma notícia encontrada</h3>
                <p>Não há matérias disponíveis neste momento. Tente atualizar a página em instantes.</p>
            </div>
        <?php else: ?>
            <div class="noticias-grid">
                <?php foreach ($noticias as $index => $noticia): ?>
                    <?php
                    $titulo = is_string($noticia['titulo'] ?? null) ? trim($noticia['titulo']) : '';
                    $fonte = is_string($noticia['fonte'] ?? null) ? trim($noticia['fonte']) : '';
                    $data = is_string($noticia['data'] ?? null) ? trim($noticia['data']) : '';
                    $link = is_string($noticia['link'] ?? null) ? trim($noticia['link']) : '';
                    $scheme = parse_url($link, PHP_URL_SCHEME);
                    $isExternalLink = filter_var($link, FILTER_VALIDATE_URL)
                        && in_array(strtolower((string) $scheme), ['http', 'https'], true);
                    $delay = min((int) $index * 70, 560);
                    ?>
                    <article class="noticia-card" style="--card-delay: <?= $delay ?>ms;">
                        <div class="noticia-card-topo">
                            <span class="noticia-badge-icone" aria-hidden="true">
                                <i class="bi bi-newspaper"></i>
                            </span>
                            <span class="noticia-fonte"><?= e($fonte !== '' ? $fonte : 'Fonte não informada') ?></span>
                            <?php if ($isExternalLink): ?>
                                <a class="noticia-icone-externo"
                                   href="<?= e($link) ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="Abrir matéria externa: <?= e($titulo !== '' ? $titulo : 'Título indisponível') ?>">
                                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                        </div>

                        <h3 class="noticia-card-titulo">
                            <?php if ($isExternalLink): ?>
                                <a href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer">
                                    <?= e($titulo !== '' ? $titulo : 'Título indisponível') ?>
                                </a>
                            <?php else: ?>
                                <?= e($titulo !== '' ? $titulo : 'Título indisponível') ?>
                            <?php endif; ?>
                        </h3>

                        <footer class="noticia-card-rodape">
                            <span class="noticia-data">
                                <i class="bi bi-calendar3" aria-hidden="true"></i>
                                <?= e($data !== '' ? $data : 'Data não informada') ?>
                            </span>
                            <?php if ($isExternalLink): ?>
                                <a class="noticia-ler"
                                   href="<?= e($link) ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="Ler matéria: <?= e($titulo !== '' ? $titulo : 'Título indisponível') ?>">
                                    Ler matéria <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</section>
<script>
    setTimeout(() => window.location.reload(), 30 * 60 * 1000);
</script>
