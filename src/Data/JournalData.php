<?php

declare(strict_types=1);

namespace App\Data;

final class JournalData
{
    /**
     * @return array<int, array{
     *   slug: string,
     *   title: string,
     *   category: string,
     *   date: string,
     *   reading_time: string,
     *   excerpt: string,
     *   image: string,
     *   image_alt: string,
     *   sections: array<int, array{heading: string, body: string}>
     * }>
     */
    public static function articles(): array
    {
        return [
            [
                'slug' => 'story-of-el-zaguan',
                'title' => 'The Story of El Zaguán: A Granada Restaurant Since 2001',
                'category' => 'Heritage',
                'date' => '2026-11-18',
                'reading_time' => '4 min read',
                'excerpt' => 'Located on Av. la Sirena beside Granada Cathedral, El Zaguán has built its table around grilled meats, Nicaraguan cooking, and family hospitality since 2001.',
                'image' => '/assets/media/authentic/granada-cathedral-landmark-1200w.webp',
                'image_alt' => 'Granada Cathedral near Restaurante El Zaguán on Av. la Sirena',
                'sections' => [
                    [
                        'heading' => 'A Neighborhood Table Beside the Cathedral',
                        'body' => 'In Granada, daily life unfolds around the historic center. Steps from the east side of Granada Cathedral on Av. la Sirena, Restaurante El Zaguán opened in 2001 as a family-run dining room dedicated to two enduring pillars of the city’s table: charcoal-grilled cuts and traditional Nicaraguan dishes.',
                    ],
                    [
                        'heading' => 'Keeping the Kitchen Grounded',
                        'body' => 'Rather than chasing passing dining trends, the kitchen has stayed focused on recognizable plates executed with care—Filete Don Bernando, Churrasco, Parrillada, house-made chorizo, and Granada classics such as Vigorón Granadino and Pío V.',
                    ],
                    [
                        'heading' => 'Registered Trademark, Press & SICCS Certification',
                        'body' => 'Restaurante El Zaguán holds a registered trademark in Nicaragua protecting the exclusivity of its logo, and has been featured in international travel guides including Condé Nast Traveler (2013), Los Angeles Times (2014), Lonely Planet (2016), and The Huffington Post (2016). The restaurant also holds the SICCS quality and sustainability certificate delivered by SITCA and CATA Centroamérica.',
                    ],
                    [
                        'heading' => 'Serving Both Locals and Travelers',
                        'body' => 'Today, El Zaguán welcomes families, neighborhood regulars, and international visitors exploring Granada’s colonial streets, while extending the same menu to takeaway and direct local delivery.',
                    ],
                ],
            ],
            [
                'slug' => 'traditional-nicaraguan-food',
                'title' => 'A Taste of Nicaragua: Traditional Flavors Worth Discovering',
                'category' => 'Culinary Tradition',
                'date' => '2026-11-12',
                'reading_time' => '5 min read',
                'excerpt' => 'From yuca-based vigorón and house chorizo to citrus-cured ceviche and sweet desserts, Nicaraguan cuisine balances heartiness with bright contrast.',
                'image' => '/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-1200w.webp',
                'image_alt' => 'Plated steak medallion served at Restaurante El Zaguán in Granada',
                'sections' => [
                    [
                        'heading' => 'Rooted in Everyday Ingredients',
                        'body' => 'Nicaraguan cooking relies on direct, honest pairings: tender root vegetables, bright citrus, savory pork, and slow-simmered sauces. At El Zaguán, those traditions appear right alongside the grill menu.',
                    ],
                    [
                        'heading' => 'Plates Served at Our Table',
                        'body' => 'Guests starting a meal often begin with Vigorón Granadino, Chorizo el Zaguán, or fresh Ceviche before moving to plates such as Nicaraguita, Costilla Hermoseada, or Costa Brava Corvina.',
                    ],
                    [
                        'heading' => 'Finishing with Classic Sweets',
                        'body' => 'A Nicaraguan meal rarely ends without something sweet. Our dessert list preserves local staples including Pío V, Buñuelos, Tres Leches, Flan de Coco, Icacos de Miel, and Mousse de Calala.',
                    ],
                ],
            ],
            [
                'slug' => 'art-of-grilling-steak',
                'title' => 'The Art of Grilling: Discover the Flavors of a Great Steak',
                'category' => 'The Grill',
                'date' => '2026-11-05',
                'reading_time' => '4 min read',
                'excerpt' => 'Why the grill remains the centerpiece of El Zaguán’s kitchen—from Churrasco and Filete Mignon to shared Parrillada platters.',
                'image' => '/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-1200w.webp',
                'image_alt' => 'Grilled steak dish served at Restaurante El Zaguán',
                'sections' => [
                    [
                        'heading' => 'Respecting the Cut',
                        'body' => 'A memorable steak begins with choosing the right cut for the occasion. Whether a guest prefers the tenderness of Filete Mignon, the bold character of Churrasco, or the generous portion of Filete Don Bernando, balance and timing on the grill define the plate.',
                    ],
                    [
                        'heading' => 'Signature Steakhouse Selections',
                        'body' => 'Our grill menu spans individual 8 oz cuts—including Filete Jalapeño and Filete a la Pimienta—as well as mixed Parrillada platters designed for sharing across the table.',
                    ],
                    [
                        'heading' => 'Unrushed Service',
                        'body' => 'Great grilled meat is best enjoyed straight from the kitchen, paired with cold refreshments, coffee, or a shared starter while conversation settles around the table.',
                    ],
                ],
            ],
            [
                'slug' => 'what-to-eat-in-granada',
                'title' => 'What to Eat in Granada, Nicaragua',
                'category' => 'Granada Guide',
                'date' => '2026-10-28',
                'reading_time' => '5 min read',
                'excerpt' => 'An introduction to Granada’s defining dishes—from vigorón in the historic center to grilled meats and tropical fruit refreshments.',
                'image' => '/assets/media/authentic/granada-cathedral-landmark-1200w.webp',
                'image_alt' => 'Historic center and Cathedral of Granada, Nicaragua',
                'sections' => [
                    [
                        'heading' => 'Granada’s Signature Dish: Vigorón',
                        'body' => 'No culinary visit to Granada is complete without Vigorón Granadino—boiled yuca topped with crisp chicharrón and tangy cabbage slaw. It is a staple of the city and a natural way to open a meal.',
                    ],
                    [
                        'heading' => 'Grilled Meats & Coastal Seafood',
                        'body' => 'Beyond street-food classics, Granada’s dining rooms are known for hearty grilled meats—churrasco, steaks, and pork ribs—alongside fresh corvina and shrimp dishes.',
                    ],
                    [
                        'heading' => 'Natural Juices & Traditional Desserts',
                        'body' => 'Granada’s warm climate makes refrescos naturales (fresh fruit drinks) an essential companion to lunch or dinner, followed by desserts like Flan de Coco or Mousse de Calala.',
                    ],
                ],
            ],
            [
                'slug' => 'nicaraguan-vigoron',
                'title' => 'Discover Vigorón: One of Nicaragua’s Most Traditional Dishes',
                'category' => 'Culinary Tradition',
                'date' => '2026-10-20',
                'reading_time' => '3 min read',
                'excerpt' => 'Three humble ingredients—yuca, chicharrón, and cabbage slaw—form one of Granada’s most recognizable culinary symbols.',
                'image' => '/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-1200w.webp',
                'image_alt' => 'Culinary plating at Restaurante El Zaguán in Granada',
                'sections' => [
                    [
                        'heading' => 'Contrast in Every Bite',
                        'body' => 'Vigorón is built on contrast: soft, warm boiled yuca beneath crunchy chicharrón and crisp, vinegar-dressed cabbage curtido. Nothing is superfluous, and every element plays a structural role.',
                    ],
                    [
                        'heading' => 'A Granada Classic on the Starters Menu',
                        'body' => 'At El Zaguán, Vigorón Granadino appears on our starters list so both first-time visitors and returning locals can enjoy it right at the table before grilled mains arrive.',
                    ],
                ],
            ],
            [
                'slug' => 'restaurant-near-granada-cathedral',
                'title' => 'A Culinary Stop Beside Granada Cathedral',
                'category' => 'Granada Guide',
                'date' => '2026-10-14',
                'reading_time' => '4 min read',
                'excerpt' => 'Just off the east side of Granada Cathedral on Av. la Sirena, El Zaguán offers a welcoming pause from exploring the historic center.',
                'image' => '/assets/media/authentic/granada-cathedral-landmark-1200w.webp',
                'image_alt' => 'Granada Cathedral in the historic center of Granada, Nicaragua',
                'sections' => [
                    [
                        'heading' => 'In the Heart of the Historic Center',
                        'body' => 'Granada’s yellow-and-white Cathedral anchors the city’s main plaza and surrounding colonial blocks. Stepping onto Av. la Sirena on the Cathedral’s east side brings you directly to Restaurante El Zaguán.',
                    ],
                    [
                        'heading' => 'Easy to Reach Before or After Sightseeing',
                        'body' => 'Whether you are walking between historic churches and plazas or heading back to your hotel after an afternoon tour, our central address makes lunch or dinner effortless.',
                    ],
                ],
            ],
            [
                'slug' => 'nicaraguan-desserts',
                'title' => 'Desserts and Sweet Traditions of Nicaragua',
                'category' => 'Culinary Tradition',
                'date' => '2026-10-06',
                'reading_time' => '4 min read',
                'excerpt' => 'A closer look at the six traditional desserts on our menu—Pío V, Buñuelos, Tres Leches, Flan de Coco, Icacos de Miel, and Mousse de Calala.',
                'image' => '/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-1200w.webp',
                'image_alt' => 'Dining table at Restaurante El Zaguán in Granada',
                'sections' => [
                    [
                        'heading' => 'Heritage Sweets Still Served Today',
                        'body' => 'Nicaraguan dessert traditions blend colonial-era baking with tropical fruit and coconut. Pío V—a rich cake soaked in spiced syrup—and crisp Buñuelos remain beloved holiday and everyday treats.',
                    ],
                    [
                        'heading' => 'From Coconut Flan to Passion Fruit Mousse',
                        'body' => 'Alongside Tres Leches and Flan de Coco, our dessert menu features Icacos de Miel (sweetened cocoplum preserve) and Mousse de Calala, showcasing Nicaragua’s bright passion fruit.',
                    ],
                ],
            ],
            [
                'slug' => 'special-dinner-granada',
                'title' => 'Planning a Special Dinner in Granada, Nicaragua',
                'category' => 'Hospitality',
                'date' => '2026-09-29',
                'reading_time' => '4 min read',
                'excerpt' => 'How to request a table, coordinate group dining, or plan a family celebration at Restaurante El Zaguán.',
                'image' => '/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-1200w.webp',
                'image_alt' => 'Evening steak dinner at Restaurante El Zaguán',
                'sections' => [
                    [
                        'heading' => 'Requesting Your Table in Advance',
                        'body' => 'For family dinners, anniversaries, or group gatherings in Granada, submitting a reservation request ahead of time helps our host team prepare your seating. Every online request is reviewed and confirmed by our staff.',
                    ],
                    [
                        'heading' => 'Large Groups & Direct Phone Coordination',
                        'body' => 'Our online form accommodates parties of up to 20 guests. For larger groups or special celebration requests, calling +505 2552-2522 or +505 8886-6099 connects you directly with our team.',
                    ],
                ],
            ],
            [
                'slug' => 'coffee-and-nicaraguan-hospitality',
                'title' => 'Coffee and Hospitality: The Importance of Local Flavors',
                'category' => 'Hospitality',
                'date' => '2026-09-21',
                'reading_time' => '3 min read',
                'excerpt' => 'From brewed coffee to espresso after dinner, unhurried conversation over a warm cup is part of Nicaraguan dining culture.',
                'image' => '/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-1200w.webp',
                'image_alt' => 'Table service at Restaurante El Zaguán in Granada',
                'sections' => [
                    [
                        'heading' => 'The Final Chapter of a Meal',
                        'body' => 'In Nicaraguan hospitality, a meal does not end when the main plates are cleared. Offering brewed coffee or espresso alongside dessert invites guests to linger and enjoy the company at their table.',
                    ],
                    [
                        'heading' => 'Served Alongside Traditional Desserts',
                        'body' => 'Both brewed coffee and espresso are available on our beverages menu and pair naturally with Tres Leches, Flan de Coco, or Buñuelos.',
                    ],
                ],
            ],
            [
                'slug' => 'dining-guide-granada-nicaragua',
                'title' => 'A Guide to Dining in Granada for International Travelers',
                'category' => 'Granada Guide',
                'date' => '2026-09-15',
                'reading_time' => '5 min read',
                'excerpt' => 'Practical tips for visitors dining in Granada’s historic center—how to find Av. la Sirena, order online, or request a table.',
                'image' => '/assets/media/authentic/granada-cathedral-landmark-1200w.webp',
                'image_alt' => 'Granada Cathedral landmark near Restaurante El Zaguán',
                'sections' => [
                    [
                        'heading' => 'Finding Your Way Around the Center',
                        'body' => 'Selected among Lonely Planet’s Best in Travel 2027 top 50 destinations worldwide (an award received by CATA Centroamérica), Granada’s historic core is compact and walkable. Restaurante El Zaguán sits right on Av. la Sirena on the Cathedral’s east side.',
                    ],
                    [
                        'heading' => 'Dine-In, Takeaway, or Local Delivery',
                        'body' => 'Whether you prefer sitting down for a full grilled dinner, picking up takeaway, or ordering delivery to your accommodation via WhatsApp, our menu is listed transparently in US dollars.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        foreach (self::articles() as $article) {
            if ($article['slug'] === $slug) {
                return $article;
            }
        }
        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function related(string $currentSlug, int $limit = 3): array
    {
        $out = [];
        foreach (self::articles() as $article) {
            if ($article['slug'] !== $currentSlug) {
                $out[] = $article;
            }
            if (count($out) >= $limit) {
                break;
            }
        }
        return $out;
    }
}
