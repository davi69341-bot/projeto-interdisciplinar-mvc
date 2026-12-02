<!-- Página inicial com apresentação do projeto, fórum, apoio, valores e perguntas frequentes. -->
<div class="home-page">
    <section class="home-hero" aria-labelledby="home-title">
        <div class="home-hero-copy">
            <p class="eyebrow">Informação, acolhimento e rede de apoio</p>
            <h1 id="home-title">Ninguém deveria atravessar a violência sozinha.</h1>
            <p class="home-intro">
                O entrenós é um projeto para ampliar a conversa sobre violência contra a mulher,
                compartilhar informação confiável e aproximar mulheres de caminhos de apoio.
            </p>
            <div class="home-hero-actions">
                <a class="button button-dark" href="#feminicidio"><i class="bi bi-book" aria-hidden="true"></i> Entenda o tema</a>
            </div>
            <p class="home-hero-note"><span aria-hidden="true">✦</span> Um espaço pensado para escutar sem julgar.</p>
        </div>

        <figure class="hero-illustration home-hero-photo">
            <img class="home-hero-photo-image" src="<?= asset('img/site/home-rede.jpg') ?>"
                alt="Quatro mulheres conversam e compartilham ideias em um ambiente claro.">
            <figcaption class="hero-illustration-message">
                <span class="illustration-mark" aria-hidden="true">✳</span>
                <p>Mulheres diversas.<br><strong>Ideias que se fortalecem em diálogo.</strong></p>
                <span class="illustration-caption">ENCONTROS QUE AMPLIAM HORIZONTES</span>
            </figcaption>
        </figure>
    </section>

    <section class="home-manifesto" aria-label="Propósito do projeto">
        <span class="manifesto-mark" aria-hidden="true">“</span>
        <p>Falar sobre violência é também abrir espaço para prevenção, proteção e recomeços.</p>
        <span class="manifesto-caption">INFORMAÇÃO É UMA FORMA DE CUIDADO</span>
    </section>

    <section class="femicide-section" id="feminicidio" aria-labelledby="femicide-title">
        <div class="section-heading">
            <p class="eyebrow">Compreender para prevenir</p>
            <h2 id="femicide-title">Feminicídio não começa no último ato.</h2>
            <p>
                Feminicídio é o assassinato de uma mulher por razões da condição do sexo feminino,
                relacionado à violência doméstica e familiar ou ao menosprezo e à discriminação contra
                mulheres. É uma violência extrema, mas sua prevenção começa antes: com informação,
                proteção e uma rede que leva cada sinal a sério.
            </p>
        </div>

        <div class="femicide-content">
            <article class="femicide-quote">
                <span class="quote-symbol" aria-hidden="true">✳</span>
                <p>Violência não é só agressão física. Controle, humilhação, ameaça e isolamento também importam.</p>
                <span class="quote-caption">RECONHECER É UM PRIMEIRO PASSO</span>
            </article>
            <div class="femicide-details">
                <div class="femicide-detail">
                    <span class="detail-number">01</span>
                    <div>
                        <h3>Preste atenção aos sinais</h3>
                        <p>Ciúme usado para controlar, afastamento de pessoas queridas, ameaças e restrição de escolhas podem indicar uma relação abusiva.</p>
                    </div>
                </div>
                <div class="femicide-detail">
                    <span class="detail-number">02</span>
                    <div>
                        <h3>Acolha sem culpar</h3>
                        <p>Cada pessoa tem seu tempo e contexto. Escutar, acreditar e respeitar suas decisões ajuda a fortalecer a busca por apoio.</p>
                    </div>
                </div>
                <div class="femicide-detail">
                    <span class="detail-number">03</span>
                    <div>
                        <h3>Conheça os direitos</h3>
                        <p>A Lei Maria da Penha prevê mecanismos de prevenção e proteção. Desde 2024, o feminicídio é um crime autônomo na legislação brasileira.</p>
                    </div>
                </div>
                <a class="home-text-link" href="https://www.planalto.gov.br/ccivil_03/_ato2023-2026/2024/lei/l14994.htm">
                    <i class="bi bi-file-earmark-text" aria-hidden="true"></i> Consultar a Lei 14.994/2024
                </a>
            </div>
        </div>
    </section>

    <section class="forum-section" id="forum" aria-labelledby="forum-title">
        <div class="forum-copy">
            <p class="eyebrow">Conversa da comunidade</p>
            <h2 id="forum-title">Um fórum para conversar com respeito e no seu tempo.</h2>
            <p>
                Escolha um tema, compartilhe uma pergunta e converse com a comunidade no seu tempo.
                As respostas podem ser denunciadas pela comunidade.
            </p>
            <a class="button button-light" href="<?= url('forum/index') ?>"><i class="bi bi-chat-heart" aria-hidden="true"></i> Acessar o fórum</a>
        </div>
        <div class="forum-preview" aria-label="Prévia dos temas do fórum">
            <div class="forum-preview-header">
                <span class="forum-preview-dot"></span>
                <span class="forum-preview-dot"></span>
                <span class="forum-preview-dot"></span>
                <span class="forum-preview-label">FÓRUM ENTRENÓS</span>
            </div>
            <div class="forum-preview-content">
                <span class="forum-preview-tag">UM ESPAÇO SEGURO, NO SEU TEMPO</span>
                <p>Histórias, perguntas e apoio.<br><strong>Sem pressa. Sem julgamento.</strong></p>
                <div class="forum-preview-lines" aria-hidden="true"><span></span><span></span><span></span></div>
            </div>
            <span class="forum-preview-status"><span aria-hidden="true">✦</span> Conversas com respeito e acolhimento</span>
        </div>
    </section>

    <section class="values-section" id="sobre" aria-labelledby="values-title">
        <div class="section-heading values-heading">
            <p class="eyebrow">O que guia este espaço</p>
            <h2 id="values-title">Acolher também é respeitar o tempo de cada uma.</h2>
        </div>
        <div class="values-grid">
            <article class="value-card">
                <span class="value-icon" aria-hidden="true">♡</span>
                <h3>Escuta sem julgamento</h3>
                <p>Ninguém precisa provar o que sente para merecer respeito e acolhimento.</p>
            </article>
            <article class="value-card">
                <span class="value-icon" aria-hidden="true">✳</span>
                <h3>Informação responsável</h3>
                <p>Conteúdo para orientar, sem substituir atendimento especializado ou impor decisões.</p>
            </article>
            <article class="value-card">
                <span class="value-icon" aria-hidden="true"><i class="bi bi-signpost-2"></i></span>
                <h3>Mais caminhos de apoio</h3>
                <p>Conhecer serviços e direitos pode ajudar cada mulher a encontrar o próximo passo possível.</p>
            </article>
        </div>
    </section>

    <section class="urgent-help" id="apoio" aria-labelledby="urgent-title">
        <div class="urgent-copy">
            <p class="eyebrow">Você não precisa resolver tudo agora</p>
            <h2 id="urgent-title">Precisa de ajuda ou quer orientar alguém?</h2>
            <p>Há serviços gratuitos disponíveis em todo o Brasil. Se puder, procure um lugar seguro e fale com alguém de confiança.</p>
        </div>
        <div class="urgent-resources">
            <a class="urgent-resource urgent-resource-featured" href="tel:180">
                <span class="resource-number">180</span>
                <span><strong>Central de Atendimento à Mulher</strong><small>Orientação e denúncia, gratuita e disponível 24 horas.</small></span>
                <span class="resource-arrow" aria-hidden="true"><i class="bi bi-telephone"></i></span>
            </a>
            <a class="urgent-resource" href="tel:190">
                <span class="resource-number">190</span>
                <span><strong>Emergência policial</strong><small>Se houver perigo imediato, ligue para a Polícia Militar.</small></span>
                <span class="resource-arrow" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
            </a>
            <a class="urgent-more" href="https://www.gov.br/mulheres/pt-br/ligue180">
                <i class="bi bi-link-45deg" aria-hidden="true"></i> Conheça o Ligue 180 no portal oficial
            </a>
        </div>
    </section>

    <section class="home-faq" id="duvidas" aria-labelledby="faq-title">
        <div class="home-faq-inner">
            <div class="section-heading home-faq-heading">
                <p class="eyebrow">Respostas para seguir no seu tempo</p>
                <h2 id="faq-title">Perguntas frequentes.</h2>
                <p>Informações gerais para ajudar você a encontrar caminhos, sem pressão para decidir tudo agora.</p>
            </div>

            <div class="home-faq-list">
                <details class="home-faq-item">
                    <summary>O entrenós é um serviço de emergência ou atendimento profissional?</summary>
                    <div class="home-faq-answer">
                        <p>
                            Não. O entrenós é um projeto de informação e comunidade; não realiza atendimento individual
                            e não substitui serviços profissionais ou de emergência. Para conhecer canais oficiais de
                            orientação e apoio, acesse a <a href="<?= url('central/index') ?>">Central de acolhimento</a>.
                        </p>
                    </div>
                </details>

                <details class="home-faq-item">
                    <summary>O que fazer se houver perigo imediato?</summary>
                    <div class="home-faq-answer">
                        <p>
                            Em perigo imediato, ligue <a href="tel:190">190</a>. Em uma urgência de saúde, ligue
                            <a href="tel:192">192 (SAMU)</a>. O <a href="tel:180">Ligue 180</a> oferece orientação
                            sobre direitos e serviços, mas não substitui o 190 em uma emergência. Considere sempre
                            o que é seguro na sua situação.
                        </p>
                    </div>
                </details>

                <details class="home-faq-item">
                    <summary>Não tenho certeza se estou vivendo violência. Posso buscar orientação?</summary>
                    <div class="home-faq-answer">
                        <p>
                            Sim. Você não precisa saber como nomear o que está acontecendo nem decidir o que fazer
                            antes de pedir orientação. O Ligue 180 pode informar sobre direitos e serviços; compartilhe
                            apenas o que se sentir confortável em contar.
                        </p>
                    </div>
                </details>

                <details class="home-faq-item">
                    <summary>Preciso contar tudo ou reunir provas para pedir ajuda?</summary>
                    <div class="home-faq-answer">
                        <p>
                            Não. Você pode pedir orientação sem contar todos os detalhes ou reunir documentos e registros.
                            Se algo estiver à mão e for seguro, pode ser útil, mas não se coloque em risco para obter
                            essas informações.
                        </p>
                    </div>
                </details>

                <details class="home-faq-item">
                    <summary>Como encontro serviços de atendimento na minha região?</summary>
                    <div class="home-faq-answer">
                        <p>
                            A <a href="<?= url('central/index#atendimento-especializado') ?>">Central de acolhimento</a>
                            reúne links para consultar a rede oficial por região. Você também pode ligar para o 180 e
                            perguntar quais serviços atendem sua cidade. Horários e formas de atendimento podem variar;
                            confirme as informações antes de se deslocar.
                        </p>
                    </div>
                </details>

                <details class="home-faq-item">
                    <summary>Preciso criar uma conta para usar o site?</summary>
                    <div class="home-faq-answer">
                        <p>
                            Não para consultar as páginas informativas e ler tópicos públicos. Para criar um tópico,
                            responder ou interagir no fórum, é necessário entrar em uma conta.
                            <a href="<?= url('user/create') ?>">Criar conta</a>.
                        </p>
                    </div>
                </details>

                <details class="home-faq-item">
                    <summary>Posso publicar anonimamente no fórum?</summary>
                    <div class="home-faq-answer">
                        <p>
                            Ao criar um tópico, você pode marcar a opção “Publicar este tópico anonimamente”.
                            Isso altera como sua autoria aparece naquele tópico, mas não garante anonimato total nem
                            se aplica a outros espaços. Evite incluir nomes, endereço, telefone ou detalhes que possam
                            identificar você ou outra pessoa.
                        </p>
                    </div>
                </details>

                <details class="home-faq-item">
                    <summary>Como posso apoiar alguém que me contou sobre uma situação de violência?</summary>
                    <div class="home-faq-answer">
                        <p>
                            Escute sem julgar, acredite no que a pessoa conta e evite pressioná-la por decisões.
                            Respeite o tempo dela e pergunte que tipo de apoio seria útil. Se houver perigo imediato,
                            ligue 190; a <a href="<?= url('central/index') ?>">Central de acolhimento</a> reúne outros
                            caminhos oficiais de orientação.
                        </p>
                    </div>
                </details>
            </div>

            <div class="home-faq-cta">
                <p>Quer conhecer os canais oficiais e outras opções de atendimento?</p>
                <a class="button button-dark" href="<?= url('central/index') ?>">
                    <i class="bi bi-heart-pulse" aria-hidden="true"></i> Acessar a Central de acolhimento
                </a>
            </div>
        </div>
    </section>

</div>
