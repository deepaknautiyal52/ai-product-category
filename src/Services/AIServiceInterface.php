<?php

namespace App\Services;

interface AIServiceInterface
{
    /**
     * Send a prompt to the AI provider and return the raw JSON text
     * (matching PRODUCT_SCHEMA) it responds with.
     */
    public function generate(string $prompt): string;
}
