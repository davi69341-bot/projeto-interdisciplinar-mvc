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
