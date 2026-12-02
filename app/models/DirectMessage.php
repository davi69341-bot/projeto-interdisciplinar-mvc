<?php

namespace App\Models;

/** Consultas e gravações de conversas privadas entre membros da comunidade. */
class DirectMessage
{
    /** Lista contatos visíveis, última mensagem e quantidade de mensagens não lidas. */
    public static function contacts(int $userId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT contact.id_usuario AS id, contact.nome AS name,
                    contact.sobrenome AS last_name,
                    contact.foto_perfil AS profile_photo,
                    (SELECT message.texto
                     FROM mensagem_privada AS message
                     WHERE (message.id_remetente = ? AND message.id_destinatario = contact.id_usuario)
                        OR (message.id_destinatario = ? AND message.id_remetente = contact.id_usuario)
                     ORDER BY message.id_mensagem DESC
                     LIMIT 1) AS last_message,
                    (SELECT message.data_mensagem
                     FROM mensagem_privada AS message
                     WHERE (message.id_remetente = ? AND message.id_destinatario = contact.id_usuario)
                        OR (message.id_destinatario = ? AND message.id_remetente = contact.id_usuario)
                     ORDER BY message.id_mensagem DESC
                     LIMIT 1) AS last_message_at,
                    (SELECT COUNT(*)
                     FROM mensagem_privada AS message
                     WHERE message.id_remetente = contact.id_usuario
                       AND message.id_destinatario = ?
                       AND message.lida_em IS NULL) AS unread_count,
                    EXISTS (
                        SELECT 1
                        FROM mensagem_privada AS message
                        WHERE (message.id_remetente = ? AND message.id_destinatario = contact.id_usuario)
                           OR (message.id_destinatario = ? AND message.id_remetente = contact.id_usuario)
                    ) AS has_history
             FROM usuario AS contact
             WHERE contact.visivel_comunidade = 1
               AND contact.id_usuario <> ?
             ORDER BY has_history DESC, last_message_at DESC, contact.nome, contact.sobrenome'
        );
        $stmt->execute([
            $userId,
            $userId,
            $userId,
            $userId,
            $userId,
            $userId,
            $userId,
            $userId,
        ]);

        return $stmt->fetchAll();
    }

    /** Retorna as mensagens mais recentes entre duas pessoas em ordem cronológica. */
    public static function between(int $userId, int $contactId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT message.id_mensagem AS id,
                    message.id_remetente AS sender_id,
                    message.texto AS body,
                    message.data_mensagem AS created_at
             FROM (
                 SELECT id_mensagem, id_remetente, texto, data_mensagem
                 FROM mensagem_privada
                 WHERE (id_remetente = ? AND id_destinatario = ?)
                    OR (id_remetente = ? AND id_destinatario = ?)
                 ORDER BY id_mensagem DESC
                 LIMIT 100
             ) AS message
             ORDER BY message.id_mensagem'
        );
        $stmt->execute([$userId, $contactId, $contactId, $userId]);

        return $stmt->fetchAll();
    }

    /** Marca como lidas as mensagens recebidas do contato selecionado. */
    public static function markAsRead(int $userId, int $contactId): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE mensagem_privada
             SET lida_em = CURRENT_TIMESTAMP
             WHERE id_remetente = ? AND id_destinatario = ? AND lida_em IS NULL'
        );
        $stmt->execute([$contactId, $userId]);
    }

    /** Grava uma mensagem somente se o destinatário continuar visível e for outra conta. */
    public static function create(int $senderId, int $recipientId, string $body): bool
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO mensagem_privada (id_remetente, id_destinatario, texto)
             SELECT ?, contact.id_usuario, ?
             FROM usuario AS contact
             WHERE contact.id_usuario = ?
               AND contact.id_usuario <> ?
               AND contact.visivel_comunidade = 1'
        );
        $stmt->execute([$senderId, $body, $recipientId, $senderId]);

        return $stmt->rowCount() === 1;
    }
}
