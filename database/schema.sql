CREATE DATABASE IF NOT EXISTS meu_mvc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE meu_mvc;

CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    sobrenome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    foto_perfil VARCHAR(255) DEFAULT NULL,
    banner_perfil VARCHAR(255) DEFAULT NULL,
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

CREATE TABLE IF NOT EXISTS denuncia (
    id_denuncia INT NOT NULL AUTO_INCREMENT,
    motivo VARCHAR(255) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'aberta',
    data_denuncia DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_comentario INT NOT NULL,
    id_usuario INT NOT NULL,
    PRIMARY KEY (id_denuncia),
    UNIQUE KEY uq_denuncia_comentario_usuario (id_comentario, id_usuario),
    KEY fk_denuncia_comentario (id_comentario),
    KEY fk_denuncia_usuario (id_usuario),
    CONSTRAINT fk_denuncia_comentario
        FOREIGN KEY (id_comentario) REFERENCES comentario (id_comentario)
        ON DELETE CASCADE,
    CONSTRAINT fk_denuncia_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
        ON DELETE CASCADE,
    CONSTRAINT ck_denuncia_status
        CHECK (status IN ('aberta', 'analisada', 'arquivada'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
