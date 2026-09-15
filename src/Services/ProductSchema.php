<?php

namespace App\Services;

class ProductSchema
{
    public const SCHEMA = [
        'type' => 'object',
        'properties' => [
            'products' => [
                'type' => 'array',
                'items' => [
                    'type' => 'object',
                    'properties' => [
                        'name' => ['type' => 'string'],
                        'description' => ['type' => 'string'],
                        'image_keywords' => ['type' => 'string'],
                    ],
                    'required' => ['name', 'description', 'image_keywords'],
                    'additionalProperties' => false,
                ],
            ],
        ],
        'required' => ['products'],
        'additionalProperties' => false,
    ];
}
