<?php

namespace App\Controllers;

use App\Services\ProductService;

class AIController
{
    public function suggest(): void
    {
        
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $topic = trim($input['topic'] ?? 'Christmas');
        $provider = $input['provider'] ?? null;

        try {
            $products = (new ProductService())->getSuggestions($topic, $provider);
            echo json_encode(['products' => $products]);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
