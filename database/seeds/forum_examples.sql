USE meu_mvc;

-- Todas as contas, pessoas, perguntas e respostas abaixo são fictícias.
-- O hash aleatório impede o uso de uma senha padrão para essas contas demonstrativas.
INSERT INTO usuario (nome, sobrenome, email, senha_hash, perfil)
SELECT 'Marina', 'Alves', 'marina.alves@forum.example.test',
       '$2y$10$RbOLifqTuoWBKFzQyJG7aOiw070/NFt.WsImWt.nUamCrTiY0CkMi', 'usuaria'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM usuario WHERE email = 'marina.alves@forum.example.test'
);

INSERT INTO usuario (nome, sobrenome, email, senha_hash, perfil)
SELECT 'Júlia', 'Ferreira', 'julia.ferreira@forum.example.test',
       '$2y$10$RbOLifqTuoWBKFzQyJG7aOiw070/NFt.WsImWt.nUamCrTiY0CkMi', 'usuaria'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM usuario WHERE email = 'julia.ferreira@forum.example.test'
);

INSERT INTO usuario (nome, sobrenome, email, senha_hash, perfil)
SELECT 'Camila', 'Rocha', 'camila.rocha@forum.example.test',
       '$2y$10$RbOLifqTuoWBKFzQyJG7aOiw070/NFt.WsImWt.nUamCrTiY0CkMi', 'usuaria'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM usuario WHERE email = 'camila.rocha@forum.example.test'
);

INSERT INTO publicacao (titulo, texto, anonima, status, id_usuario, id_categoria)
SELECT exemplo.titulo, exemplo.texto, 0, 'ativa', usuario.id_usuario, categoria.id_categoria
FROM (
    SELECT
        'Como apoiar uma amiga sem pressioná-la?' AS titulo,
        'Uma pessoa próxima pode estar passando por um momento difícil. Como oferecer apoio respeitando o tempo e as escolhas dela? Quero aprender a escutar melhor e compartilhar informações confiáveis somente se ela quiser.' AS texto,
        'marina.alves@forum.example.test' AS email,
        'rede-de-apoio' AS slug
    UNION ALL
    SELECT
        'Onde buscar orientação confiável sobre direitos e medidas protetivas?',
        'Tenho dúvidas gerais sobre onde encontrar informações seguras sobre direitos e serviços de atendimento. Que instituições oficiais podem orientar, sem precisar compartilhar detalhes pessoais aqui?',
        'julia.ferreira@forum.example.test',
        'direitos'
    UNION ALL
    SELECT
        'O que pode ajudar a cuidar de mim em uma fase difícil?',
        'Estou tentando pensar em pequenas formas de cuidar do meu bem-estar no dia a dia. Que hábitos simples ou redes de apoio fizeram diferença para vocês?',
        'camila.rocha@forum.example.test',
        'acolhimento'
) AS exemplo
INNER JOIN usuario ON usuario.email = exemplo.email
INNER JOIN categoria ON categoria.slug = exemplo.slug
WHERE NOT EXISTS (
    SELECT 1
    FROM publicacao existente
    WHERE existente.titulo = exemplo.titulo
      AND existente.id_usuario = usuario.id_usuario
      AND existente.id_categoria = categoria.id_categoria
);

INSERT INTO comentario (id_publicacao, texto, status, id_usuario)
SELECT publicacao.id_publicacao, exemplo.texto, 'ativo', usuario.id_usuario
FROM (
    SELECT
        'Como apoiar uma amiga sem pressioná-la?' AS titulo,
        'marina.alves@forum.example.test' AS topic_email,
        'julia.ferreira@forum.example.test' AS email,
        'Às vezes, dizer que estou disponível para ouvir, sem exigir explicações ou decisões, já ajuda. Também pode ser bom perguntar que tipo de apoio ela prefere e respeitar a resposta.' AS texto
    UNION ALL
    SELECT
        'Como apoiar uma amiga sem pressioná-la?',
        'marina.alves@forum.example.test',
        'camila.rocha@forum.example.test',
        'Acredito que acolher sem julgar e ajudar a procurar serviços confiáveis, se a pessoa pedir, são caminhos importantes. Cada situação é diferente e ela deve poder decidir o que é melhor para si.'
    UNION ALL
    SELECT
        'Onde buscar orientação confiável sobre direitos e medidas protetivas?',
        'julia.ferreira@forum.example.test',
        'marina.alves@forum.example.test',
        'A Defensoria Pública e os serviços públicos de atendimento podem orientar sobre a realidade de cada região. As opções e os procedimentos variam, então é melhor confirmar diretamente com um serviço oficial.'
    UNION ALL
    SELECT
        'Onde buscar orientação confiável sobre direitos e medidas protetivas?',
        'julia.ferreira@forum.example.test',
        'camila.rocha@forum.example.test',
        'O Ligue 180 é um canal oficial de informação e orientação. Em uma emergência imediata, o serviço policial é o 190. Se for seguro, também vale consultar páginas oficiais do governo.'
    UNION ALL
    SELECT
        'O que pode ajudar a cuidar de mim em uma fase difícil?',
        'camila.rocha@forum.example.test',
        'marina.alves@forum.example.test',
        'Para mim, dividir tarefas em passos pequenos e conversar com alguém de confiança ajudou. O que funciona varia de pessoa para pessoa, e buscar apoio profissional também pode ser uma opção.'
    UNION ALL
    SELECT
        'O que pode ajudar a cuidar de mim em uma fase difícil?',
        'camila.rocha@forum.example.test',
        'julia.ferreira@forum.example.test',
        'Tenho tentado reservar alguns minutos para descansar e manter contato com pessoas que me fazem bem. Não precisa resolver tudo de uma vez, cada pequeno passo conta.'
) AS exemplo
INNER JOIN usuario AS autora_topico ON autora_topico.email = exemplo.topic_email
INNER JOIN publicacao
    ON publicacao.titulo = exemplo.titulo
   AND publicacao.id_usuario = autora_topico.id_usuario
INNER JOIN usuario ON usuario.email = exemplo.email
WHERE publicacao.status = 'ativa'
  AND publicacao.anonima = 0
  AND NOT EXISTS (
      SELECT 1
      FROM comentario existente
      WHERE existente.id_publicacao = publicacao.id_publicacao
        AND existente.id_usuario = usuario.id_usuario
        AND existente.texto = exemplo.texto
  );
