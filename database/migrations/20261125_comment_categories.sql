USE meu_mvc;

ALTER TABLE comentario
    ADD COLUMN categoria VARCHAR(20) NOT NULL DEFAULT 'reflexao' AFTER texto,
    ADD CONSTRAINT ck_comentario_categoria
        CHECK (categoria IN ('apoio', 'duvida', 'informacao', 'reflexao'));
