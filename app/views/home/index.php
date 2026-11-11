<!-- Saída rápida: leva a outro site sem deixar esta página no histórico "voltar" -->
<a href="https://www.google.com"
    onclick="window.location.replace(this.href); return false;"
    class="btn btn-danger btn-sm position-fixed top-0 end-0 m-3 shadow"
    style="z-index: 1030"
    title="Sair rapidamente desta página">
    Saída rápida ✕
</a>

<!-- HERO: apresentação -->
<section class="p-5 mb-4 bg-white border rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold">Vozes Seguras</h1>
    <p class="lead mx-auto" style="max-width: 640px">
        Um espaço para informação, acolhimento e orientação sobre
        violência doméstica e direitos das mulheres.
    </p>
    <div class="d-flex flex-wrap justify-content-center gap-2">
        <a class="btn btn-primary btn-lg" href="<?= url('user/create') ?>">Criar conta</a>
        <!-- TODO: trocar o # pela página de login, quando existir -->
        <a class="btn btn-outline-primary btn-lg" href="#">Entrar</a>
    </div>
</section>

<!-- AJUDA IMEDIATA -->
<div class="alert alert-danger d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4" role="alert">
    <div>
        <h2 class="h5 alert-heading mb-1">Precisa de ajuda agora?</h2>
        <p class="mb-0">Se você está em risco imediato, ligue para a polícia. A ligação é gratuita.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-danger" href="tel:180">Ligue 180 · Central de Atendimento à Mulher</a>
        <a class="btn btn-outline-danger" href="tel:190">Ligue 190 · Emergência</a>
    </div>
</div>

<!-- TRÊS CARDS -->
<section class="row row-cols-1 row-cols-md-3 g-4 mb-4">
    <div class="col">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
                <h2 class="h5 card-title">Fórum</h2>
                <p class="card-text">
                    Faça perguntas, compartilhe experiências e encontre apoio
                    em uma comunidade de mulheres.
                </p>
                <!-- TODO: trocar o # pela página do fórum, quando existir -->
                <a href="#" class="btn btn-primary mt-auto">Acessar o fórum</a>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
                <h2 class="h5 card-title">Conteúdos</h2>
                <p class="card-text">
                    Materiais confiáveis sobre violência doméstica, formas de
                    pedir ajuda e canais de atendimento.
                </p>
                <!-- TODO: trocar o # pela página de conteúdos, quando existir -->
                <a href="#" class="btn btn-primary mt-auto">Ver conteúdos</a>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
                <h2 class="h5 card-title">Seus direitos</h2>
                <p class="card-text">
                    Entenda o que a Lei Maria da Penha (Lei nº 11.340/2006)
                    garante e como ela pode proteger você.
                </p>
                <!-- TODO: trocar o # pela página de direitos, quando existir -->
                <a href="#" class="btn btn-primary mt-auto">Saiba mais</a>
            </div>
        </div>
    </div>
</section>

<!-- AVISO -->
<p class="text-center text-muted small mb-0">
    Esta plataforma é um recurso complementar de informação e apoio. Ela não
    substitui o atendimento psicológico, jurídico ou policial.
</p>