<?php

namespace App\Services;

use PDO;

class ChatService
{
    public function getOrCreateConversation(string $visitorId, ?string $visitorName = null): array
    {
        $pdo = Database::get();

        $stmt = $pdo->prepare('SELECT * FROM conversations WHERE visitor_id = ?');
        $stmt->execute([$visitorId]);
        $conversation = $stmt->fetch();

        if ($conversation) {
            if ($visitorName && empty($conversation['visitor_name'])) {
                $update = $pdo->prepare('UPDATE conversations SET visitor_name = ? WHERE id = ?');
                $update->execute([$visitorName, $conversation['id']]);
                $conversation['visitor_name'] = $visitorName;
            }

            return $conversation;
        }

        $insert = $pdo->prepare('INSERT INTO conversations (visitor_id, visitor_name) VALUES (?, ?)');
        $insert->execute([$visitorId, $visitorName]);

        $stmt->execute([$visitorId]);

        return $stmt->fetch();
    }

    public function addMessage(int $conversationId, string $sender, string $body): array
    {
        $pdo = Database::get();

        $readByAdmin = $sender === 'admin' ? 1 : 0;
        $readByCustomer = $sender === 'customer' ? 1 : 0;

        $insert = $pdo->prepare(
            'INSERT INTO chat_messages (conversation_id, sender, body, read_by_admin, read_by_customer)
             VALUES (?, ?, ?, ?, ?)'
        );
        $insert->execute([$conversationId, $sender, $body, $readByAdmin, $readByCustomer]);
        $messageId = (int) $pdo->lastInsertId();

        $pdo->prepare('UPDATE conversations SET updated_at = CURRENT_TIMESTAMP, status = "open" WHERE id = ?')
            ->execute([$conversationId]);

        $stmt = $pdo->prepare('SELECT * FROM chat_messages WHERE id = ?');
        $stmt->execute([$messageId]);

        return $stmt->fetch();
    }

    public function getMessagesSince(int $conversationId, int $afterId, ?string $markReadFor = null): array
    {
        $pdo = Database::get();

        $stmt = $pdo->prepare(
            'SELECT * FROM chat_messages WHERE conversation_id = ? AND id > ? ORDER BY id ASC'
        );
        $stmt->execute([$conversationId, $afterId]);
        $messages = $stmt->fetchAll();

        if ($markReadFor === 'admin') {
            $pdo->prepare('UPDATE chat_messages SET read_by_admin = 1 WHERE conversation_id = ? AND sender = "customer"')
                ->execute([$conversationId]);
        } elseif ($markReadFor === 'customer') {
            $pdo->prepare('UPDATE chat_messages SET read_by_customer = 1 WHERE conversation_id = ? AND sender = "admin"')
                ->execute([$conversationId]);
        }

        return $messages;
    }

    public function listConversations(): array
    {
        $pdo = Database::get();

        return $pdo->query('
            SELECT
                c.id, c.visitor_id, c.visitor_name, c.status, c.updated_at,
                (SELECT body FROM chat_messages m WHERE m.conversation_id = c.id ORDER BY m.id DESC LIMIT 1) AS last_message,
                (SELECT COUNT(*) FROM chat_messages m WHERE m.conversation_id = c.id AND m.sender = "customer" AND m.read_by_admin = 0) AS unread_count
            FROM conversations c
            ORDER BY c.updated_at DESC
        ')->fetchAll();
    }

    public function getConversation(int $conversationId): ?array
    {
        $pdo = Database::get();

        $stmt = $pdo->prepare('SELECT * FROM conversations WHERE id = ?');
        $stmt->execute([$conversationId]);
        $conversation = $stmt->fetch();

        return $conversation ?: null;
    }
}
