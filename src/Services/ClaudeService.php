<?php

namespace App\Services;

class ClaudeService implements AIServiceInterface
{
    public function generate(string $prompt): string
    {
        if (CLAUDE_API_KEY === '') {
            throw new \RuntimeException('CLAUDE_API_KEY is not set. Add it to product-category/.env.');
        }

        $baseUrl = CLAUDE_API_URL !== '' ? rtrim(CLAUDE_API_URL, '/') : 'https://api.anthropic.com';

        $body = [
            'model' => CLAUDE_MODEL,
            'max_tokens' => 4096,
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
            'output_config' => [
                'format' => [
                    'type' => 'json_schema',
                    'schema' => ProductSchema::SCHEMA,
                ],
            ],
        ];

        $ch = curl_init($baseUrl . '/v1/messages');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($body),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-api-key: ' . CLAUDE_API_KEY,
                'anthropic-version: 2023-06-01',
            ],
            CURLOPT_TIMEOUT => 60,
        ]);

        $raw = curl_exec($ch);
        if ($raw === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new \RuntimeException('Claude API request failed: ' . $error);
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = json_decode($raw, true);
        if ($httpCode >= 400) { 
            $message = $decoded['error']['message'] ?? $raw;
            throw new \RuntimeException("Claude API error ({$httpCode}): {$message}");
        }

        foreach ($decoded['content'] as $block) { 
            if ($block['type'] === 'text') {
                return $block['text']; 
            }
        }

        throw new \RuntimeException('No text block in Claude response.');
    }
}
