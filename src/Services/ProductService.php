<?php

namespace App\Services;

class ProductService
{
    public function getSuggestions(string $topic, ?string $provider = null): array
    {
        $prompt = PromptService::buildProductPrompt($topic);

        $aiManager = new AIManager($provider);
        $raw = $aiManager->generate($prompt);
        
        $decoded = json_decode($raw, true);
      
        if (!is_array($decoded) || !isset($decoded['products'])) {
            throw new \RuntimeException('AI response was not valid product JSON.');
        }

       $imageService = new ImageService();

       return $imageService->attachImages($decoded['products']);
    }
}
