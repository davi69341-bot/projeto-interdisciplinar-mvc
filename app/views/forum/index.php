<section class="container py-4">
    <div class="mb-4">
        <h1>Fórum entrenós</h1>
        <p class="lead">Um espaço para informação, acolhimento e troca respeitosa.</p>
        <p>Esta página é uma apresentação inicial. Publicações e comentários ainda não estão disponíveis.</p>
    </div>

    <h2 class="h4 mb-3">Temas para conversar</h2>
    <div class="row g-3">
        <div class="col-md-6">
            <article class="card h-100">
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2">Informação</span>
                    <h3 class="h5 card-title">Como reconhecer sinais de uma relação abusiva?</h3>
                    <p class="card-text">Controle, ameaças e isolamento também são formas de violência.</p>
                </div>
            </article>
        </div>
        <div class="col-md-6">
            <article class="card h-100">
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2">Rede de apoio</span>
                    <h3 class="h5 card-title">Como apoiar alguém sem julgar?</h3>
                    <p class="card-text">Escutar e respeitar o tempo de cada pessoa pode fazer diferença.</p>
                </div>
            </article>
        </div>
        <div class="col-md-6">
            <article class="card h-100">
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2">Direitos</span>
                    <h3 class="h5 card-title">Onde buscar orientação e ajuda?</h3>
                    <p class="card-text">Conheça serviços de atendimento e informações confiáveis.</p>
                </div>
            </article>
        </div>
    </div>

    <section class="mt-4" aria-labelledby="comentarios-titulo">
        <h2 class="h4" id="comentarios-titulo">Comentários</h2>
        <p class="text-muted">Conversa sobre: Como reconhecer sinais de uma relação abusiva?</p>

        <div class="card">
            <div class="card-body">
                <article class="mb-3">
                    <h3 class="h6 mb-1">Exemplo 1</h3>
                    <p class="mb-0">Controle excessivo e afastamento de pessoas próximas podem ser sinais importantes.</p>
                </article>

                <article class="mb-3">
                    <h3 class="h6 mb-1">Exemplo 2</h3>
                    <p class="mb-0">Cada situação é diferente. Conversar com alguém de confiança pode ajudar.</p>
                </article>

                <form>
                    <div class="mb-3">
                        <label class="form-label" for="novo-comentario">Deixe seu comentário</label>
                        <textarea class="form-control" id="novo-comentario" name="comentario" rows="3"
                            placeholder="Escreva com respeito e acolhimento..."></textarea>
                    </div>
                    <button class="btn btn-primary" type="button">Comentar</button>
                </form>
            </div>
        </div>
    </section>

    <p class="mt-4"><a href="<?= url('home/index') ?>">Voltar para a página inicial</a></p>
</section>
