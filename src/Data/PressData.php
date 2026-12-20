<?php

declare(strict_types=1);

namespace App\Data;

final class PressData
{
    public const BEST_IN_TRAVEL_URL = 'https://www.bestintravelmagazine.com/';

    /**
     * @return array<int, array{publication: string, region: string, year: string, title: string, summary: string, url: string}>
     */
    public static function mentions(): array
    {
        return [
            [
                'publication' => 'Condé Nast Traveler',
                'region' => 'USA / International',
                'year' => '2013',
                'title' => 'Nicaragua Travel Guide: The Best Restaurants, Sites, Hotels, and Tours',
                'summary' => 'Highlights Restaurante El Zaguán beside Granada Cathedral for its grilled specialties and local Nicaraguan dishes.',
                'url' => 'https://www.cntraveler.com/stories/2013-06-03/nicaragua-travel-guide-the-best-restaraunts-sites-hotels-and-tours',
            ],
            [
                'publication' => 'Lonely Planet',
                'region' => 'International',
                'year' => '2016',
                'title' => 'El Zaguán — Granada Steakhouse Guide',
                'summary' => 'Featured in Lonely Planet’s Granada dining guide as a classic steakhouse behind Granada Cathedral.',
                'url' => 'https://www.lonelyplanet.com/nicaragua/granada-and-the-masaya-region/granada/restaurants/steakhouse/el-zaguan',
            ],
            [
                'publication' => 'Los Angeles Times',
                'region' => 'USA',
                'year' => '2014',
                'title' => 'Nicaragua emerging as prime tourist destination',
                'summary' => 'Travel feature spotlighting Granada and Nicaragua’s growing culinary and cultural appeal.',
                'url' => 'https://www.latimes.com/travel/la-tr-nicaragua-20140309-story.html',
            ],
            [
                'publication' => 'The Huffington Post',
                'region' => 'USA',
                'year' => '2016',
                'title' => '16 Reasons to Bring Your Toddler to Nicaragua',
                'summary' => 'Family travel feature noting welcoming dining experiences in Granada.',
                'url' => 'https://www.huffpost.com/entry/16-reasons-to-bring-your-_b_9812326',
            ],
            [
                'publication' => 'Rewired and Retired in Nicaragua',
                'region' => 'Travel Blog',
                'year' => '2011',
                'title' => 'El Zaguán… Best Steak in Nicaragua',
                'summary' => 'Early traveler review celebrating El Zaguán’s grilled steaks and warm Granada hospitality.',
                'url' => 'https://retirenicaragua.wordpress.com/2011/10/17/el-zaguan-best-steak-in-nicaragua/',
            ],
            [
                'publication' => 'Turismo Sin Fronteras',
                'region' => 'Central America',
                'year' => '2026',
                'title' => 'Granada Culinary & Parrilla Feature',
                'summary' => 'Regional travel media feature showcasing El Zaguán’s open-fire grill and traditional Nicaraguan plates.',
                'url' => 'https://www.facebook.com/TurismoSinFronteras506/posts/restaurante-el-zagu%C3%A1n-granada-nicaragua-restaurante-elzaguan-granada-nicaragua-t/1324418143053296/',
            ],
            [
                'publication' => 'AllRestaurants Magazine',
                'region' => 'Europe / International',
                'year' => '2026',
                'title' => 'El Zaguán — Granada Restaurant Catalog',
                'summary' => 'Listed in AllRestaurants’ international gastronomy guide for Granada, Nicaragua.',
                'url' => 'https://allrestaurants.eu/en/restaurants/american/en-nicaragua/en-granada-nic/el-zaguan-1',
            ],
            [
                'publication' => 'Granada Ciudad Creativa',
                'region' => 'Granada, Nicaragua',
                'year' => '2026',
                'title' => 'Restaurante El Zaguán — Granada Creative City Profile',
                'summary' => 'Featured in the official Granada Ciudad Creativa guide highlighting local gastronomy and cultural heritage.',
                'url' => 'https://granadaciudadcreativa.com/restaurante-el-zaguan/',
            ],
        ];
    }
}
