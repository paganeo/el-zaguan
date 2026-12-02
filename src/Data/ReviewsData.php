<?php

declare(strict_types=1);

namespace App\Data;

final class ReviewsData
{
    /**
     * Verified Tripadvisor reviews translated into English from the existing site's
     * attributed Tripadvisor section.
     *
     * @return array<int, array{title: string, author: string, location: string, date: string, summary: string}>
     */
    public static function tripadvisorReviews(): array
    {
        return [
            [
                'title' => 'Great food, flavors, and service',
                'author' => 'katie',
                'location' => 'Somerset, United Kingdom',
                'date' => 'March 2026',
                'summary' => 'After walking through Granada, she found El Zaguán a fantastic stop: a sizzling parrillada served hot, meats cooked to order, smoky corn, potatoes, and plantains, paired with an authentic atmosphere and attentive service.',
            ],
            [
                'title' => 'The best ribs in town',
                'author' => 'Gordon B',
                'location' => 'Royal Tunbridge Wells, United Kingdom',
                'date' => 'January 2026',
                'summary' => 'Praised the ribs, Nicaraguan cuisine, and the care put into the dining room, along with the central location and knowledgeable, attentive staff.',
            ],
            [
                'title' => 'Incredible steak',
                'author' => 'dark reviews',
                'location' => 'La Plaine-Saint-Denis, France',
                'date' => 'August 2025',
                'summary' => 'Called the grilled steak one of the best of his trip through Nicaragua, celebrating its traditional sides—chorizo, cheese, plantains, rice, and beans—and excellent service.',
            ],
        ];
    }

    /**
     * Verified Google Maps review themes from public Google Maps feedback.
     *
     * @return array<int, array{topic: string, summary: string}>
     */
    public static function googleMapsHighlights(): array
    {
        return [
            [
                'topic' => 'Steaks & Grilled Cuts',
                'summary' => 'Google Maps reviewers consistently highlight the Churrasco, Filet Mignon, and Filet Jalapeño as tender, flavorful, and cooked to order.',
            ],
            [
                'topic' => 'Traditional Nicaraguan Flavors',
                'summary' => 'Guests frequently mention traditional local soups, sweet plantains, and classic Nicaraguan desserts including Tres Leches and Pío V.',
            ],
            [
                'topic' => 'Location & Hospitality',
                'summary' => 'Diners note the welcoming atmosphere on Av. la Sirena beside Granada Cathedral and helpful, English-friendly table service.',
            ],
        ];
    }
}
