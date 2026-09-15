<?php

namespace App\Services;

/**
 * NOTE: Gemini is outside the Anthropic/Claude tooling this project otherwise
 * relies on, so this endpoint shape (generateContent + responseSchema) is
 * written from general public API knowledge, not a verified reference doc -
 * double check against https://ai.google.dev/api/generate-content if it errors.
 */
class GeminiService implements AIServiceInterface
{
    public function generate(string $prompt): string
    {
        if (GEMINI_API_KEY === '') {
            throw new \RuntimeException('GEMINI_API_KEY is not set. Add it to product-category/.env.');
        }

        $baseUrl = rtrim(GEMINI_API_URL, '/');
        $url = "{$baseUrl}/v1beta/models/" . GEMINI_MODEL . ':generateContent?key=' . GEMINI_API_KEY;

        $body = [
            'contents' => [
                ['parts' => [['text' => $prompt]]],
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'responseSchema' => ProductSchema::SCHEMA,
            ],
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($body),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 60,
        ]);

        $raw = curl_exec($ch);
        if ($raw === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new \RuntimeException('Gemini API request failed: ' . $error);
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = json_decode($raw, true);

        if ($httpCode >= 400) {
            $message = $decoded['error']['message'] ?? $raw;
            throw new \RuntimeException("Gemini API error ({$httpCode}): {$message}");
        }

        $text = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? null;
        if ($text === null) {
            throw new \RuntimeException('No text found in Gemini response.');
        }

        return $text;
    }
}
