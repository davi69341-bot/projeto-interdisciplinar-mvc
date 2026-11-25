USE meu_mvc;

ALTER TABLE comentario
    ADD COLUMN curtidos_por JSON DEFAULT NULL AFTER data_comentario;

DROP TABLE IF EXISTS curtida_comentario;
