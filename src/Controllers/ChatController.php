<?php

namespace App\Controllers;

use App\Services\AdminAuth;
use App\Services\ChatService;

class ChatController
{
    private ChatService $chat;

    public function __construct()
    {
        $this->chat = new ChatService();
    }

    public function handle(string $action, array $input): void
    {
        header('Content-Type: application/json');

        try {
            $result = match ($action) {
                'customer_start' => $this->customerStart($input),
                'customer_send' => $this->customerSend($input),
                'customer_poll' => $this->customerPoll($input),
                'admin_list' => $this->adminList(),
                'admin_messages' => $this->adminMessages($input),
                'admin_send' => $this->adminSend($input),
                default => throw new \InvalidArgumentException('Unknown action.'),
            };

            echo json_encode($result);
        } catch (\Throwable $e) {
            http_response_code($e instanceof \InvalidArgumentException ? 400 : 500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    private function customerStart(array $input): array
    {
        $visitorId = $this->requireVisitorId($input);
        $visitorName = trim($input['visitor_name'] ?? '') ?: null;

        $conversation = $this->chat->getOrCreateConversation($visitorId, $visitorName);
        $messages = $this->chat->getMessagesSince((int) $conversation['id'], 0, 'customer');

        return ['conversation_id' => (int) $conversation['id'], 'messages' => $messages];
    }

    private function customerSend(array $input): array
    {
        $visitorId = $this->requireVisitorId($input);
        $body = trim($input['body'] ?? '');

        if ($body === '') {
            throw new \InvalidArgumentException('Message body is required.');
        }

        $conversation = $this->chat->getOrCreateConversation($visitorId);
        $message = $this->chat->addMessage((int) $conversation['id'], 'customer', $body);

        return ['message' => $message];
    }

    private function customerPoll(array $input): array
    {
        $visitorId = $this->requireVisitorId($input);
        $afterId = (int) ($input['after_id'] ?? 0);

        $conversation = $this->chat->getOrCreateConversation($visitorId);
        $messages = $this->chat->getMessagesSince((int) $conversation['id'], $afterId, 'customer');

        return ['messages' => $messages];
    }

    private function adminList(): array
    {
        $this->requireAdmin();

        return ['conversations' => $this->chat->listConversations()];
    }

    private function adminMessages(array $input): array
    {
        $this->requireAdmin();

        $conversationId = (int) ($input['conversation_id'] ?? 0);
        $afterId = (int) ($input['after_id'] ?? 0);

        if (!$conversationId || !$this->chat->getConversation($conversationId)) {
            throw new \InvalidArgumentException('Conversation not found.');
        }

        return ['messages' => $this->chat->getMessagesSince($conversationId, $afterId, 'admin')];
    }

    private function adminSend(array $input): array
    {
        $this->requireAdmin();

        $conversationId = (int) ($input['conversation_id'] ?? 0);
        $body = trim($input['body'] ?? '');

        if (!$conversationId || !$this->chat->getConversation($conversationId)) {
            throw new \InvalidArgumentException('Conversation not found.');
        }

        if ($body === '') {
            throw new \InvalidArgumentException('Message body is required.');
        }

        $message = $this->chat->addMessage($conversationId, 'admin', $body);

        return ['message' => $message];
    }

    private function requireVisitorId(array $input): string
    {
        $visitorId = trim($input['visitor_id'] ?? '');

        if ($visitorId === '') {
            throw new \InvalidArgumentException('visitor_id is required.');
        }

        return $visitorId;
    }

    private function requireAdmin(): void
    {
        if (!AdminAuth::isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['error' => 'Not authenticated.']);
            exit;
        }
    }
}
