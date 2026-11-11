<div class="home-page">
    <section class="home-hero" aria-labelledby="home-title">
        <div class="home-hero-copy">
            <p class="eyebrow">Uma comunidade de escuta</p>
            <h1 id="home-title">O que você viveu também merece ser ouvido.</h1>
            <p class="home-intro">
                Um espaço para mulheres compartilharem experiências, encontrarem apoio
                e lembrarem que não precisam passar por nada sozinhas.
            </p>
        </div>

        <aside class="home-welcome" id="comunidade">
            <h2>Você está entre nós.</h2>
            <p>Compartilhe no seu tempo. Use um nome anônimo. Leia com respeito.</p>
        </aside>
    </section>

    <section class="community-layout" id="relatos" aria-labelledby="stories-title">
        <div class="stories-column">
            <div class="stories-heading">
                <div>
                    <p class="eyebrow">Histórias reais</p>
                    <h2 id="stories-title">Relatos da comunidade</h2>
                </div>

                <form class="story-search" role="search" aria-label="Buscar relatos">
                    <label class="visually-hidden" for="story-search">Buscar relatos</label>
                    <span aria-hidden="true">⌕</span>
                    <input id="story-search" type="search" placeholder="Buscar relato" disabled>
                    <button type="button" disabled>Buscar</button>
                </form>
            </div>

            <div class="story-topics" aria-label="Temas da comunidade">
                <span class="topic-pill topic-pill-active">Todos</span>
                <span class="topic-pill">Acolhimento</span>
                <span class="topic-pill">Assédio</span>
                <span class="topic-pill">Violência psicológica</span>
                <span class="topic-pill">Rede de apoio</span>
            </div>

            <div class="stories-empty">
                <p class="eyebrow">Um espaço seguro, no seu tempo</p>
                <p>Os relatos da comunidade aparecerão aqui em breve.</p>
            </div>
        </div>

        <aside class="share-card" id="contar-relato">
            <p class="eyebrow">Sua voz importa</p>
            <h2>Quer contar o que aconteceu?</h2>
            <p>Seu relato pode ser o primeiro passo de uma conversa. Você decide quando e como compartilhar.</p>
            <div class="home-account-actions">
                <a class="button button-dark" href="<?= url('user/create') ?>">Criar uma conta</a>
                <a class="home-login-link" href="<?= url('auth/login') ?>">Já tenho cadastro</a>
            </div>
        </aside>
    </section>

    <section class="support-section" aria-labelledby="support-title">
        <p class="eyebrow">Informação e apoio</p>
        <h2 id="support-title">Você não precisa passar por isso sozinha.</h2>

        <div class="support-grid">
            <article class="support-card">
                <h3>Fórum</h3>
                <p>Faça perguntas, compartilhe experiências e encontre apoio em uma comunidade de mulheres.</p>
                <a href="#">Acessar o fórum</a>
            </article>
            <article class="support-card">
                <h3>Conteúdos</h3>
                <p>Materiais confiáveis sobre violência doméstica, formas de pedir ajuda e canais de atendimento.</p>
                <a href="#">Ver conteúdos</a>
            </article>
            <article class="support-card">
                <h3>Seus direitos</h3>
                <p>Entenda o que a Lei Maria da Penha garante e como ela pode proteger você.</p>
                <a href="#">Saiba mais</a>
            </article>
        </div>
    </section>

    <section class="urgent-help" aria-labelledby="urgent-title">
        <div>
            <h2 id="urgent-title">Precisa de ajuda agora?</h2>
            <p>Se você está em risco imediato, ligue para a polícia. A ligação é gratuita.</p>
        </div>
        <div class="urgent-links">
            <a href="tel:180">Ligue 180 · Central de Atendimento à Mulher</a>
            <a href="tel:190">Ligue 190 · Emergência</a>
        </div>
    </section>

    <p class="home-disclaimer">
        Esta plataforma é um recurso complementar de informação e apoio. Ela não substitui
        o atendimento psicológico, jurídico ou policial.
    </p>
</div>
