<?php

namespace App\Services;

class PromptService
{
    public static function buildProductPrompt(string $topic): string
    {
        $prompt = "Suggest 6 products related to: {$topic}. " .
            'For each product return a short catchy name, a 1-2 sentence description, ' .
            'and 2-3 image search keywords that best represent it visually.';

            //  $prompt = "Suggest 6 products related to: {$topic}. " .
            // 'For each product return a short catchy name, a 1-2 sentence description. ' ;
          

        return $prompt;
    }
}
