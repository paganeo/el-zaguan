<?php

declare(strict_types=1);

namespace App\Data;

/**
 * Verified OlaClick menu snapshot for Restaurante El Zaguan.
 * Source of truth: https://elzaguan.olaclick.menu/products
 * Last verified: 2026-12-02
 *
 * Staff can update item names, descriptions, prices, or availability here
 * whenever the live OlaClick catalog changes.
 */
final class MenuData
{
    public const VERIFIED_DATE = '2026-12-02';
    public const OLACLICK_MENU_URL = 'https://elzaguan.olaclick.menu/products';
    public const OLACLICK_INFO_URL = 'https://elzaguan.ola.click/info';

    /**
     * @return array<int, array{
     *   id: string,
     *   title: string,
     *   subtitle: string,
     *   items: array<int, array{name: string, price: string, description: string}>
     * }>
     */
    public static function categories(): array
    {
        return [
            [
                'id' => 'starters',
                'title' => 'Starters (Entradas)',
                'subtitle' => 'House-made soups, traditional Nicaraguan starters, and fresh seafood',
                'items' => [
                    [
                        'name' => 'Sopa de tomate',
                        'price' => 'US$ 4.00',
                        'description' => 'Homemade natural tomato soup.',
                    ],
                    [
                        'name' => 'Chorizo el Zaguán',
                        'price' => 'US$ 6.00',
                        'description' => 'House-made chorizo.',
                    ],
                    [
                        'name' => 'Ceviche',
                        'price' => 'US$ 7.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Coctel de camarones',
                        'price' => 'US$ 11.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Vigoron granadino',
                        'price' => 'US$ 4.00',
                        'description' => '',
                    ],
                ],
            ],
            [
                'id' => 'mains',
                'title' => 'Main Courses (Platos Fuertes)',
                'subtitle' => 'Grilled cuts, Nicaraguan specialties, seafood, and house favorites',
                'items' => [
                    [
                        'name' => 'Filete Don Bernando',
                        'price' => 'US$ 25.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Parrillada',
                        'price' => 'US$ 16.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Costa brava Corvina',
                        'price' => 'US$ 16.00',
                        'description' => 'Seafood option.',
                    ],
                    [
                        'name' => 'Filete el Zaguan',
                        'price' => 'US$ 15.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Churrasco',
                        'price' => 'US$ 15.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Churrasco Maya 8onz',
                        'price' => 'US$ 15.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Nicaraguita',
                        'price' => 'US$ 15.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Filete Mignon',
                        'price' => 'US$ 15.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Filete jalapeño 8onz',
                        'price' => 'US$ 15.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Filete a la pimienta 8onz',
                        'price' => 'US$ 15.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Brocheta el bramadero',
                        'price' => 'US$ 15.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Costilla Hermoseada',
                        'price' => 'US$ 14.50',
                        'description' => '',
                    ],
                    [
                        'name' => 'Pincho de pollo salty',
                        'price' => 'US$ 12.00',
                        'description' => '',
                    ],
                    [
                        'name' => 'Pollos rostizados la Sirena',
                        'price' => 'US$ 8.40',
                        'description' => '',
                    ],
                    [
                        'name' => 'Hamburguesa',
                        'price' => 'US$ 7.50',
                        'description' => '8 oz beef burger with onion, tomato, yellow cheese, and lettuce.',
                    ],
                    [
                        'name' => 'Wrap',
                        'price' => 'US$ 7.00',
                        'description' => 'Chicken wrap with tomato, lettuce, and cheese.',
                    ],
                ],
            ],
            [
                'id' => 'desserts',
                'title' => 'Desserts (Postres)',
                'subtitle' => 'Traditional Nicaraguan sweets and house desserts',
                'items' => [
                    ['name' => 'Pío V', 'price' => 'US$ 2.50', 'description' => ''],
                    ['name' => 'Buñuelos', 'price' => 'US$ 2.50', 'description' => ''],
                    ['name' => 'Tres Leches', 'price' => 'US$ 2.50', 'description' => ''],
                    ['name' => 'Flan de Coco', 'price' => 'US$ 2.50', 'description' => ''],
                    ['name' => 'Icacos de Miel', 'price' => 'US$ 2.50', 'description' => ''],
                    ['name' => 'Mousse de calala', 'price' => 'US$ 2.50', 'description' => ''],
                ],
            ],
            [
                'id' => 'beverages',
                'title' => 'Beverages (Bebidas)',
                'subtitle' => 'Natural juices, soft drinks, water, and coffee',
                'items' => [
                    [
                        'name' => 'Refrescos naturales',
                        'price' => 'US$ 2.00',
                        'description' => 'Variety of natural fruit refreshments.',
                    ],
                    [
                        'name' => 'Gaseosas',
                        'price' => 'US$ 1.75',
                        'description' => 'Soft drinks.',
                    ],
                    ['name' => 'Gaseosas en lata', 'price' => 'US$ 2.00', 'description' => ''],
                    ['name' => 'Agua', 'price' => 'US$ 1.25', 'description' => ''],
                    ['name' => 'Cafe', 'price' => 'US$ 1.00', 'description' => ''],
                    ['name' => 'Cafe expresso', 'price' => 'US$ 2.00', 'description' => ''],
                    ['name' => 'San Pellegrino', 'price' => 'US$ 3.00', 'description' => ''],
                ],
            ],
        ];
    }
}
