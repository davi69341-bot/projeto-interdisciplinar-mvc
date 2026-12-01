DROP PROCEDURE IF EXISTS migrate_topic_denuncias_20261201;

DELIMITER //
CREATE PROCEDURE migrate_topic_denuncias_20261201()
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.columns
        WHERE table_schema = DATABASE()
          AND table_name = 'denuncia'
          AND column_name = 'id_publicacao'
    ) THEN
        ALTER TABLE denuncia
            ADD COLUMN id_publicacao INT DEFAULT NULL AFTER id_comentario;
    END IF;

    IF EXISTS (
        SELECT 1
        FROM information_schema.columns
        WHERE table_schema = DATABASE()
          AND table_name = 'denuncia'
          AND column_name = 'id_comentario'
          AND is_nullable = 'NO'
    ) THEN
        ALTER TABLE denuncia
            MODIFY id_comentario INT DEFAULT NULL;
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.statistics
        WHERE table_schema = DATABASE()
          AND table_name = 'denuncia'
          AND index_name = 'uq_denuncia_publicacao_usuario'
    ) THEN
        ALTER TABLE denuncia
            ADD UNIQUE KEY uq_denuncia_publicacao_usuario (id_publicacao, id_usuario);
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.table_constraints
        WHERE constraint_schema = DATABASE()
          AND table_name = 'denuncia'
          AND constraint_name = 'fk_denuncia_publicacao'
          AND constraint_type = 'FOREIGN KEY'
    ) THEN
        ALTER TABLE denuncia
            ADD CONSTRAINT fk_denuncia_publicacao
            FOREIGN KEY (id_publicacao) REFERENCES publicacao (id_publicacao)
            ON DELETE CASCADE;
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.table_constraints
        WHERE constraint_schema = DATABASE()
          AND table_name = 'denuncia'
          AND constraint_name = 'ck_denuncia_alvo'
          AND constraint_type = 'CHECK'
    ) THEN
        ALTER TABLE denuncia
            ADD CONSTRAINT ck_denuncia_alvo
            CHECK (
                (id_comentario IS NOT NULL AND id_publicacao IS NULL)
                OR (id_comentario IS NULL AND id_publicacao IS NOT NULL)
            );
    END IF;
END//
DELIMITER ;

CALL migrate_topic_denuncias_20261201();
DROP PROCEDURE migrate_topic_denuncias_20261201;
