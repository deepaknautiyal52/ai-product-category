<?php

namespace App\Services;

class AIManager
{
    private AIServiceInterface $service;

    public function __construct(?string $provider = null)
    {
        $provider = strtolower($provider ?? AI_PROVIDER);

        $this->service = match ($provider) {
            'gemini' => new GeminiService(),
            'claude' => new ClaudeService(),
            default => throw new \InvalidArgumentException("Unknown AI provider: {$provider}"),
        };
    }

    public function generate(string $prompt): string
    {
        return $this->service->generate($prompt);
    }
}
