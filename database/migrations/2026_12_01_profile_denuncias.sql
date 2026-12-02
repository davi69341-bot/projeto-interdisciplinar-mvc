DROP PROCEDURE IF EXISTS migrate_profile_denuncias_20261201;

DELIMITER //
CREATE PROCEDURE migrate_profile_denuncias_20261201()
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.columns
        WHERE table_schema = DATABASE()
          AND table_name = 'denuncia'
          AND column_name = 'id_usuario_denunciado'
    ) THEN
        ALTER TABLE denuncia
            ADD COLUMN id_usuario_denunciado INT DEFAULT NULL AFTER id_publicacao;
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.statistics
        WHERE table_schema = DATABASE()
          AND table_name = 'denuncia'
          AND index_name = 'uq_denuncia_perfil_usuario'
    ) THEN
        ALTER TABLE denuncia
            ADD UNIQUE KEY uq_denuncia_perfil_usuario (id_usuario_denunciado, id_usuario);
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.table_constraints
        WHERE constraint_schema = DATABASE()
          AND table_name = 'denuncia'
          AND constraint_name = 'fk_denuncia_usuario_denunciado'
          AND constraint_type = 'FOREIGN KEY'
    ) THEN
        ALTER TABLE denuncia
            ADD CONSTRAINT fk_denuncia_usuario_denunciado
            FOREIGN KEY (id_usuario_denunciado) REFERENCES usuario (id_usuario)
            ON DELETE CASCADE;
    END IF;

    IF EXISTS (
        SELECT 1
        FROM information_schema.table_constraints
        WHERE constraint_schema = DATABASE()
          AND table_name = 'denuncia'
          AND constraint_name = 'ck_denuncia_alvo'
          AND constraint_type = 'CHECK'
    ) THEN
        ALTER TABLE denuncia
            DROP CONSTRAINT ck_denuncia_alvo;
    END IF;

    ALTER TABLE denuncia
        ADD CONSTRAINT ck_denuncia_alvo
        CHECK (
            (id_comentario IS NOT NULL AND id_publicacao IS NULL AND id_usuario_denunciado IS NULL)
            OR (id_comentario IS NULL AND id_publicacao IS NOT NULL AND id_usuario_denunciado IS NULL)
            OR (id_comentario IS NULL AND id_publicacao IS NULL AND id_usuario_denunciado IS NOT NULL)
        );
END//
DELIMITER ;

CALL migrate_profile_denuncias_20261201();
DROP PROCEDURE migrate_profile_denuncias_20261201;
