<section class="noticias-container">
    <header class="noticias-header">
        <span class="noticias-tag">INFORMAÇÃO E CONSCIENTIZAÇÃO</span>
        <h1 class="noticias-titulo">Notícias sobre proteção e enfrentamento à violência</h1>
        <p class="noticias-subtitulo">
            Acompanhe matérias recentes sobre direitos das mulheres, políticas públicas e casos noticiados na imprensa brasileira.
        </p>
        <div class="noticias-meta">
            <span>Atualizado automaticamente em: <strong><?= e($ultimaAtualizacao ?? 'Não informado') ?></strong></span>
            <button type="button" onclick="window.location.reload()" class="btn-atualizar" title="Verificar atualizações">
                ↻ Atualizar agora
            </button>
        </div>
    </header>

    <?php if (!empty($erroNoticias)): ?>
        <div class="noticias-vazio" role="alert">
            <p><?= e($erroNoticias) ?></p>
        </div>
    <?php elseif (empty($noticias)): ?>
        <div class="noticias-vazio" role="status">
            <p>Nenhuma notícia foi encontrada para os termos pesquisados.</p>
        </div>
    <?php else: ?>
        <div class="noticias-grid">
            <?php foreach ($noticias as $noticia): ?>
                <?php
                $link = is_string($noticia['link'] ?? null) ? $noticia['link'] : '';
                $scheme = parse_url($link, PHP_URL_SCHEME);
                $isExternalLink = filter_var($link, FILTER_VALIDATE_URL)
                    && in_array(strtolower((string) $scheme), ['http', 'https'], true);
                ?>
                <article class="noticia-card">
                    <div class="noticia-card-topo">
                        <span class="noticia-fonte"><?= e(is_string($noticia['fonte'] ?? null) ? $noticia['fonte'] : '') ?></span>
                        <span class="noticia-icone-externo" aria-hidden="true">↗</span>
                    </div>

                    <h2 class="noticia-card-titulo"><?= e(is_string($noticia['titulo'] ?? null) ? $noticia['titulo'] : '') ?></h2>

                    <div class="noticia-card-rodape">
                        <span class="noticia-data"><?= e(is_string($noticia['data'] ?? null) ? $noticia['data'] : '') ?></span>
                        <?php if ($isExternalLink): ?>
                            <a class="noticia-ler" href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer">Ler matéria completa →</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<script>
    setTimeout(() => window.location.reload(), 30 * 60 * 1000);
</script>
