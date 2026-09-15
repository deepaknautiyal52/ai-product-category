<?php

namespace App\Services;

/**
 * Stand-in image lookup: renders a placeholder image labeled with the
 * product's image keywords. Swap getImageUrl() for a real image search/gen
 * API (Unsplash, Pexels, your own product image DB, ...) when one is wired up.
 */
class ImageService
{
    public function getImageUrl(string $keywords): string
    {
        $label = urlencode(trim($keywords) !== '' ? $keywords : 'Product');

        return "https://placehold.co/400x300?text={$label}";
    }

    public function attachImages(array $products): array
    {
        foreach ($products as &$product) {
            $product['image_url'] = $this->getImageUrl($product['image_keywords'] ?? $product['name'] ?? '');
        }

        return $products;
    }
}
