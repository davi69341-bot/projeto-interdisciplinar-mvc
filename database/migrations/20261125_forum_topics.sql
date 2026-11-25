USE meu_mvc;

ALTER TABLE comentario
    DROP CONSTRAINT ck_comentario_categoria,
    DROP COLUMN categoria,
    ADD COLUMN id_publicacao INT NULL AFTER id_comentario,
    ADD KEY idx_comentario_publicacao (id_publicacao);

INSERT INTO publicacao (titulo, texto, anonima, status, id_usuario, id_categoria)
SELECT
    'Conversas anteriores ao fórum por temas',
    'Este tópico reúne comentários publicados antes da organização do fórum por temas. As novas conversas podem ser iniciadas em tópicos próprios.',
    0,
    'oculta',
    MIN(comentario.id_usuario),
    MAX(categoria.id_categoria)
FROM comentario
CROSS JOIN categoria
WHERE comentario.id_publicacao IS NULL
  AND categoria.slug = 'duvidas'
HAVING COUNT(*) > 0;

SET @forum_legacy_topic_id = LAST_INSERT_ID();

UPDATE comentario
SET id_publicacao = @forum_legacy_topic_id
WHERE id_publicacao IS NULL;

ALTER TABLE comentario
    MODIFY COLUMN id_publicacao INT NOT NULL,
    ADD CONSTRAINT fk_comentario_publicacao
        FOREIGN KEY (id_publicacao) REFERENCES publicacao (id_publicacao)
        ON DELETE CASCADE;
