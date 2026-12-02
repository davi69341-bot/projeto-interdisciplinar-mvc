-- Banco principal da aplicação, com suporte a caracteres Unicode.
CREATE DATABASE IF NOT EXISTS meu_mvc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE meu_mvc;

-- Contas, papéis, dados do perfil e preferências de visibilidade comunitária.
CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    sobrenome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    foto_perfil VARCHAR(255) DEFAULT NULL,
    banner_perfil VARCHAR(255) DEFAULT NULL,
    moldura_perfil VARCHAR(20) NOT NULL DEFAULT 'classica',
    descricao_perfil TEXT DEFAULT NULL,
    visivel_comunidade TINYINT(1) NOT NULL DEFAULT 1,
    senha_hash VARCHAR(255) NOT NULL,
    perfil VARCHAR(20) NOT NULL DEFAULT 'usuaria',
    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_usuario),
    UNIQUE KEY uq_usuario_email (email),
    CONSTRAINT ck_usuario_perfil
        CHECK (perfil IN ('usuaria', 'moderador', 'admin'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Mensagens privadas; lida_em nulo indica que a mensagem ainda não foi lida.
CREATE TABLE IF NOT EXISTS mensagem_privada (
    id_mensagem INT NOT NULL AUTO_INCREMENT,
    id_remetente INT NOT NULL,
    id_destinatario INT NOT NULL,
    texto TEXT NOT NULL,
    data_mensagem DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    lida_em DATETIME DEFAULT NULL,
    PRIMARY KEY (id_mensagem),
    KEY idx_mensagem_conversa (id_remetente, id_destinatario, id_mensagem),
    KEY idx_mensagem_nao_lida (id_destinatario, lida_em),
    CONSTRAINT fk_mensagem_remetente
        FOREIGN KEY (id_remetente) REFERENCES usuario (id_usuario)
        ON DELETE CASCADE,
    CONSTRAINT fk_mensagem_destinatario
        FOREIGN KEY (id_destinatario) REFERENCES usuario (id_usuario)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Temas usados para organizar os tópicos do fórum.
CREATE TABLE IF NOT EXISTS categoria (
    id_categoria INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(80) NOT NULL,
    descricao VARCHAR(255) NOT NULL,
    slug VARCHAR(80) NOT NULL,
    ativa TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id_categoria),
    UNIQUE KEY uq_categoria_nome (nome),
    UNIQUE KEY uq_categoria_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Publicações do fórum; status permite ocultar ou remover sem apagar o registro.
CREATE TABLE IF NOT EXISTS publicacao (
    id_publicacao INT NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(150) NOT NULL,
    texto TEXT NOT NULL,
    anonima TINYINT(1) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'ativa',
    data_publicacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME DEFAULT NULL,
    id_usuario INT NOT NULL,
    id_categoria INT NOT NULL,
    PRIMARY KEY (id_publicacao),
    KEY idx_publicacao_data (data_publicacao),
    KEY fk_publicacao_usuario (id_usuario),
    KEY fk_publicacao_categoria (id_categoria),
    CONSTRAINT fk_publicacao_categoria
        FOREIGN KEY (id_categoria) REFERENCES categoria (id_categoria),
    CONSTRAINT fk_publicacao_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
        ON DELETE CASCADE,
    CONSTRAINT ck_publicacao_status
        CHECK (status IN ('ativa', 'oculta', 'removida'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Respostas do fórum; curtidos_por guarda IDs de usuários em um array JSON.
CREATE TABLE IF NOT EXISTS comentario (
    id_comentario INT NOT NULL AUTO_INCREMENT,
    id_publicacao INT NOT NULL,
    texto TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'ativo',
    data_comentario DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    curtidos_por JSON DEFAULT NULL,
    id_usuario INT NOT NULL,
    PRIMARY KEY (id_comentario),
    KEY idx_comentario_data (data_comentario),
    KEY idx_comentario_publicacao (id_publicacao),
    KEY fk_comentario_usuario (id_usuario),
    CONSTRAINT fk_comentario_publicacao
        FOREIGN KEY (id_publicacao) REFERENCES publicacao (id_publicacao)
        ON DELETE CASCADE,
    CONSTRAINT fk_comentario_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
        ON DELETE CASCADE,
    CONSTRAINT ck_comentario_status
        CHECK (status IN ('ativo', 'oculto', 'removido'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Denúncias podem apontar a um único comentário, tópico ou perfil.
CREATE TABLE IF NOT EXISTS denuncia (
    id_denuncia INT NOT NULL AUTO_INCREMENT,
    motivo VARCHAR(255) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'aberta',
    data_denuncia DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_comentario INT DEFAULT NULL,
    id_publicacao INT DEFAULT NULL,
    id_usuario_denunciado INT DEFAULT NULL,
    id_usuario INT NOT NULL,
    PRIMARY KEY (id_denuncia),
    UNIQUE KEY uq_denuncia_comentario_usuario (id_comentario, id_usuario),
    UNIQUE KEY uq_denuncia_publicacao_usuario (id_publicacao, id_usuario),
    UNIQUE KEY uq_denuncia_perfil_usuario (id_usuario_denunciado, id_usuario),
    KEY fk_denuncia_comentario (id_comentario),
    KEY fk_denuncia_publicacao (id_publicacao),
    KEY fk_denuncia_usuario (id_usuario),
    CONSTRAINT fk_denuncia_comentario
        FOREIGN KEY (id_comentario) REFERENCES comentario (id_comentario)
        ON DELETE CASCADE,
    CONSTRAINT fk_denuncia_publicacao
        FOREIGN KEY (id_publicacao) REFERENCES publicacao (id_publicacao)
        ON DELETE CASCADE,
    CONSTRAINT fk_denuncia_usuario_denunciado
        FOREIGN KEY (id_usuario_denunciado) REFERENCES usuario (id_usuario)
        ON DELETE CASCADE,
    CONSTRAINT fk_denuncia_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
        ON DELETE CASCADE,
    CONSTRAINT ck_denuncia_alvo
        CHECK (
            (id_comentario IS NOT NULL AND id_publicacao IS NULL AND id_usuario_denunciado IS NULL)
            OR (id_comentario IS NULL AND id_publicacao IS NOT NULL AND id_usuario_denunciado IS NULL)
            OR (id_comentario IS NULL AND id_publicacao IS NULL AND id_usuario_denunciado IS NOT NULL)
        ),
    CONSTRAINT ck_denuncia_status
        CHECK (status IN ('aberta', 'analisada', 'arquivada'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Categorias iniciais exibidas nos filtros e formulários do fórum.
INSERT INTO categoria (id_categoria, nome, descricao, slug, ativa) VALUES
    (1, 'Acolhimento e desabafo', 'Um espaço seguro para falar e ser ouvida.', 'acolhimento', 1),
    (2, 'Direitos e leis', 'Dúvidas sobre Lei Maria da Penha, medidas protetivas e denúncia.', 'direitos', 1),
    (3, 'Rede de apoio', 'Serviços, delegacias, centros de referência e abrigos.', 'rede-de-apoio', 1),
    (4, 'Saúde e bem-estar', 'Cuidados com o corpo e a saúde emocional.', 'saude', 1),
    (5, 'Relatos e superação', 'Histórias de quem reconstruiu a vida.', 'relatos', 1),
    (6, 'Dúvidas gerais', 'Perguntas sobre o site e a comunidade.', 'duvidas', 1)
ON DUPLICATE KEY UPDATE
    nome = VALUES(nome),
    descricao = VALUES(descricao),
    slug = VALUES(slug),
    ativa = VALUES(ativa);

-- Perfis fictícios de demonstração; imagens ilustrativas, sem representar pessoas reais.
INSERT INTO usuario (
    nome, sobrenome, email, foto_perfil, banner_perfil, descricao_perfil,
    visivel_comunidade, senha_hash
) VALUES
    ('Aurora', 'Lima', 'forum-demo-aurora@exemplo.invalid',
     'img/pexels-alex-green-5699752.jpg.jpeg', 'img/pexels-george-milton-6953828.jpg.jpeg',
     'Personagem fictícia de demonstração. Aurora acredita que escuta, respeito e apoio mútuo ajudam a construir redes seguras. Imagem ilustrativa.',
     1, '$2y$10$J.IM/D63BOemLrG6wHpVXOUohSYl7IT4z6J.rPy6ozIcaWPnmR7mS'),
    ('Bia', 'Santos', 'forum-demo-bia@exemplo.invalid',
     'img/pexels-cottonbro-6603347.jpg.jpeg', 'img/pexels-yankrukov-8837176.jpg.jpeg',
     'Personagem fictícia de demonstração. Bia compartilha informações sobre direitos e caminhos de apoio, com cuidado e sem julgamentos. Imagem ilustrativa.',
     1, '$2y$10$J.IM/D63BOemLr6G6wHpVXOUohSYl7IT4z6J.rPy6ozIcaWPnmR7mS'),
    ('Lia', 'Oliveira', 'forum-demo-lia@exemplo.invalid',
     'img/pexels-mart-production-7699365.jpg.jpeg', 'img/pexels-fotosporvallim-14846901.jpg.jpeg',
     'Personagem fictícia de demonstração. Lia organiza rodas de conversa e incentiva a participação comunitária na prevenção da violência. Imagem ilustrativa.',
     1, '$2y$10$J.IM/D63BOemLr6G6wHpVXOUohSYl7IT4z6J.rPy6ozIcaWPnmR7mS'),
    ('Nina', 'Carvalho', 'forum-demo-nina@exemplo.invalid',
     'img/pexels-mikhail-nilov-7929696.jpg.jpeg', 'img/pexels-antonius-ferret-5253921.jpg.jpeg',
     'Personagem fictícia de demonstração. Nina promove educação, diálogo e relações baseadas em igualdade e respeito. Imagem ilustrativa.',
     1, '$2y$10$J.IM/D63BOemLrG6wHpVXOUohSYl7IT4z6J.rPy6ozIcaWPnmR7mS')
ON DUPLICATE KEY UPDATE
    nome = VALUES(nome),
    sobrenome = VALUES(sobrenome),
    foto_perfil = VALUES(foto_perfil),
    banner_perfil = VALUES(banner_perfil),
    descricao_perfil = VALUES(descricao_perfil),
    visivel_comunidade = VALUES(visivel_comunidade);

-- Tópicos de exemplo inseridos apenas quando ainda não existe o mesmo autor/título.
INSERT INTO publicacao (titulo, texto, anonima, id_usuario, id_categoria)
SELECT exemplo.titulo, exemplo.texto, exemplo.anonima, usuario.id_usuario, categoria.id_categoria
FROM (
    SELECT 'O que cabe numa pausa de cinco minutos?' AS titulo,
           'Tópico fictício: se você tivesse cinco minutos só seus hoje, o que escolheria? Pode ser uma música, um chá ou simplesmente respirar perto da janela.' AS texto,
           0 AS anonima, 'forum-demo-aurora@exemplo.invalid' AS email, 'acolhimento' AS categoria_slug
    UNION ALL SELECT 'Como pedir companhia sem precisar contar tudo?',
           'Pergunta de demonstração: às vezes quero companhia, mas não tenho energia para explicar tudo. Que convite simples e sem pressão ajuda você a se aproximar de alguém?',
           0, 'forum-demo-bia@exemplo.invalid', 'acolhimento'
    UNION ALL SELECT 'Pequenas vitórias que merecem ser celebradas',
           'Na lista fictícia da personagem Aurora: arrumei a mesa, pedi ajuda e respeitei meu próprio ritmo. Qual pequena vitória sua merece um coraçãozinho hoje?',
           0, 'forum-demo-lia@exemplo.invalid', 'acolhimento'
    UNION ALL SELECT 'Por onde começo a me informar sobre meus direitos?',
           'Tópico demonstrativo: quero aprender com fontes confiáveis e sem me sobrecarregar. Que passos ajudam a organizar perguntas antes de procurar orientação?',
           0, 'forum-demo-nina@exemplo.invalid', 'direitos'
    UNION ALL SELECT 'Que perguntas levar a uma conversa de orientação?',
           'Exemplo fictício para trocar ideias: anotar dúvidas antes de uma conversa ajuda? Que perguntas práticas vocês levariam, sem compartilhar detalhes pessoais?',
           0, 'forum-demo-aurora@exemplo.invalid', 'direitos'
    UNION ALL SELECT 'Como construir uma rede de apoio no meu ritmo?',
           'Pergunta de exemplo: minha rede de apoio não precisa ser enorme. Como identificar uma pessoa, serviço ou grupo com quem eu me sinta segura?',
           0, 'forum-demo-bia@exemplo.invalid', 'rede-de-apoio'
    UNION ALL SELECT 'Um mapa imaginário de lugares gentis',
           'Vamos criar um mapa de lugares acolhedores: biblioteca, praça movimentada, centro comunitário... Que espaço público costuma fazer você respirar melhor?',
           0, 'forum-demo-lia@exemplo.invalid', 'rede-de-apoio'
    UNION ALL SELECT 'Autocuidado sem transformar descanso em tarefa',
           'Exemplo fictício: quero cuidar de mim sem transformar descanso em mais uma obrigação. Qual pausa pequena funciona em um dia cheio?',
           0, 'forum-demo-nina@exemplo.invalid', 'saude'
    UNION ALL SELECT 'Trilha sonora para um novo começo',
           'Uma trilha sonora imaginária para um recomeço: qual música, som de chuva ou silêncio combina com um novo capítulo?',
           0, 'forum-demo-aurora@exemplo.invalid', 'saude'
    UNION ALL SELECT 'Recomeçar também pode ter pausas',
           'Nesta história de demonstração, recomeçar não acontece em linha reta. Que frase gentil você deixaria para alguém que está avançando devagar?',
           0, 'forum-demo-bia@exemplo.invalid', 'relatos'
    UNION ALL SELECT 'Uma habilidade nova, um passo de cada vez',
           'Tópico fictício: aprender algo novo pode começar com dez minutos. Qual habilidade divertida você gostaria de experimentar sem cobrança?',
           0, 'forum-demo-lia@exemplo.invalid', 'relatos'
    UNION ALL SELECT 'Como participar do fórum pela primeira vez?',
           'Primeira visita de demonstração: como tornar mais fácil participar sem precisar escrever um relato pessoal? Que ideias acolhem quem está chegando?',
           0, 'forum-demo-nina@exemplo.invalid', 'duvidas'
) AS exemplo
INNER JOIN usuario
    ON usuario.email = exemplo.email
INNER JOIN categoria
    ON categoria.slug = exemplo.categoria_slug
   AND categoria.ativa = 1
WHERE NOT EXISTS (
    SELECT 1
    FROM publicacao existente
    WHERE existente.id_usuario = usuario.id_usuario
      AND existente.titulo = exemplo.titulo
);

-- Respostas de exemplo inseridas sem repetir o mesmo texto para o autor/tópico.
INSERT INTO comentario (id_publicacao, texto, id_usuario)
SELECT publicacao.id_publicacao, exemplo.texto, autor.id_usuario
FROM (
    SELECT 'O que cabe numa pausa de cinco minutos?' AS titulo,
           'Eu escolheria olhar o céu por um instante. Às vezes uma pausa pequena já muda o ritmo do dia.' AS texto,
           'forum-demo-bia@exemplo.invalid' AS autor_email,
           'forum-demo-aurora@exemplo.invalid' AS autora_email
    UNION ALL SELECT 'O que cabe numa pausa de cinco minutos?',
           'Uma bebida quentinha e nenhuma meta para esses cinco minutos. Gostei da ideia de deixar a pausa ser só pausa.',
           'forum-demo-nina@exemplo.invalid', 'forum-demo-aurora@exemplo.invalid'
    UNION ALL SELECT 'Como pedir companhia sem precisar contar tudo?',
           'Um convite com opções pode ser gentil: "quer dar uma volta ou prefere só trocar mensagens?"',
           'forum-demo-lia@exemplo.invalid', 'forum-demo-bia@exemplo.invalid'
    UNION ALL SELECT 'Como pedir companhia sem precisar contar tudo?',
           'Também acho bom dizer que não precisa responder na hora. Presença pode ser leve.',
           'forum-demo-aurora@exemplo.invalid', 'forum-demo-bia@exemplo.invalid'
    UNION ALL SELECT 'Pequenas vitórias que merecem ser celebradas',
           'Pedir ajuda é uma conquista enorme. Vou anotar uma pequena vitória minha também.',
           'forum-demo-bia@exemplo.invalid', 'forum-demo-lia@exemplo.invalid'
    UNION ALL SELECT 'Pequenas vitórias que merecem ser celebradas',
           'A minha foi terminar uma tarefa no meu tempo, sem me comparar com ninguém.',
           'forum-demo-nina@exemplo.invalid', 'forum-demo-lia@exemplo.invalid'
    UNION ALL SELECT 'Por onde começo a me informar sobre meus direitos?',
           'Eu começaria reunindo as dúvidas e procurando fontes oficiais ou um serviço de orientação confiável. Cada situação tem seu contexto.',
           'forum-demo-aurora@exemplo.invalid', 'forum-demo-nina@exemplo.invalid'
    UNION ALL SELECT 'Por onde começo a me informar sobre meus direitos?',
           'Uma lista curta de perguntas pode ajudar a conversa. Se precisar, o Ligue 180 informa sobre serviços e orientações disponíveis.',
           'forum-demo-lia@exemplo.invalid', 'forum-demo-nina@exemplo.invalid'
    UNION ALL SELECT 'Que perguntas levar a uma conversa de orientação?',
           'Perguntar quais opções existem e onde encontrar informação oficial parece um começo prático, sem precisar contar mais do que você deseja.',
           'forum-demo-bia@exemplo.invalid', 'forum-demo-aurora@exemplo.invalid'
    UNION ALL SELECT 'Que perguntas levar a uma conversa de orientação?',
           'Eu anotaria também o nome do serviço e como entrar em contato novamente, se isso fizer sentido para você.',
           'forum-demo-nina@exemplo.invalid', 'forum-demo-aurora@exemplo.invalid'
    UNION ALL SELECT 'Como construir uma rede de apoio no meu ritmo?',
           'Talvez começar com uma pessoa de confiança e combinar o tipo de ajuda que seria confortável para você.',
           'forum-demo-lia@exemplo.invalid', 'forum-demo-bia@exemplo.invalid'
    UNION ALL SELECT 'Como construir uma rede de apoio no meu ritmo?',
           'Um grupo de interesse em comum também pode ser um primeiro passo. Não precisa acontecer tudo de uma vez.',
           'forum-demo-aurora@exemplo.invalid', 'forum-demo-bia@exemplo.invalid'
    UNION ALL SELECT 'Um mapa imaginário de lugares gentis',
           'Biblioteca com cantinho de leitura entra no meu mapa! Lugar calmo, histórias por perto e tempo sem pressa.',
           'forum-demo-nina@exemplo.invalid', 'forum-demo-lia@exemplo.invalid'
    UNION ALL SELECT 'Um mapa imaginário de lugares gentis',
           'Eu colocaria uma praça com sombra e movimento por perto. Adorei a ideia desse mapa coletivo.',
           'forum-demo-bia@exemplo.invalid', 'forum-demo-lia@exemplo.invalid'
    UNION ALL SELECT 'Autocuidado sem transformar descanso em tarefa',
           'Uma janela aberta, alongar os ombros e respirar um pouco já cabe em muitos dias. Sem transformar em obrigação.',
           'forum-demo-aurora@exemplo.invalid', 'forum-demo-nina@exemplo.invalid'
    UNION ALL SELECT 'Autocuidado sem transformar descanso em tarefa',
           'Para mim é deixar o celular de lado durante uma música. Se não der hoje, tudo bem também.',
           'forum-demo-lia@exemplo.invalid', 'forum-demo-nina@exemplo.invalid'
    UNION ALL SELECT 'Trilha sonora para um novo começo',
           'Hoje eu escolheria sons de chuva. Amanhã pode ser uma canção animada; a trilha muda com a gente.',
           'forum-demo-bia@exemplo.invalid', 'forum-demo-aurora@exemplo.invalid'
    UNION ALL SELECT 'Trilha sonora para um novo começo',
           'Silêncio também merece lugar nessa playlist. Um novo capítulo pode começar baixinho.',
           'forum-demo-nina@exemplo.invalid', 'forum-demo-aurora@exemplo.invalid'
    UNION ALL SELECT 'Recomeçar também pode ter pausas',
           'Eu escreveria: "seu ritmo continua sendo um ritmo". Obrigada por lembrar que pausa não apaga caminho.',
           'forum-demo-aurora@exemplo.invalid', 'forum-demo-bia@exemplo.invalid'
    UNION ALL SELECT 'Recomeçar também pode ter pausas',
           'Um passo pequeno ainda é um passo. E pedir companhia também pode fazer parte do percurso.',
           'forum-demo-lia@exemplo.invalid', 'forum-demo-bia@exemplo.invalid'
    UNION ALL SELECT 'Uma habilidade nova, um passo de cada vez',
           'Quero aprender a cuidar de plantas. Até escolher uma muda pequena já parece um começo divertido.',
           'forum-demo-nina@exemplo.invalid', 'forum-demo-lia@exemplo.invalid'
    UNION ALL SELECT 'Uma habilidade nova, um passo de cada vez',
           'Eu tentaria desenho, sem pensar em resultado. Só testar cores e ver no que dá.',
           'forum-demo-aurora@exemplo.invalid', 'forum-demo-lia@exemplo.invalid'
    UNION ALL SELECT 'Como participar do fórum pela primeira vez?',
           'Pode começar só lendo ou comentando sobre um tema leve. Não é preciso compartilhar uma história pessoal.',
           'forum-demo-bia@exemplo.invalid', 'forum-demo-nina@exemplo.invalid'
    UNION ALL SELECT 'Como participar do fórum pela primeira vez?',
           'Uma pergunta simples já abre conversa. E você pode parar quando quiser; o espaço é seu também.',
           'forum-demo-lia@exemplo.invalid', 'forum-demo-nina@exemplo.invalid'
) AS exemplo
INNER JOIN usuario autor
    ON autor.email = exemplo.autor_email
INNER JOIN usuario autora
    ON autora.email = exemplo.autora_email
INNER JOIN publicacao
    ON publicacao.titulo = exemplo.titulo
   AND publicacao.id_usuario = autora.id_usuario
WHERE NOT EXISTS (
    SELECT 1
    FROM comentario existente
    WHERE existente.id_publicacao = publicacao.id_publicacao
      AND existente.id_usuario = autor.id_usuario
      AND existente.texto = exemplo.texto
);
