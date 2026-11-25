USE meu_mvc;

ALTER TABLE usuario
    ADD COLUMN visivel_comunidade TINYINT(1) NOT NULL DEFAULT 1
    AFTER banner_perfil;
