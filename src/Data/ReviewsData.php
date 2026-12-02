<?php

declare(strict_types=1);

namespace App\Data;

final class ReviewsData
{
    public const GOOGLE_MAPS_PLACE_URL = 'https://www.google.com/maps/place/Restaurante+El+Zagu%C3%A1n/@11.9296264,-85.9526062,17z/data=!3m1!4b1!4m6!3m5!1s0x8f740c953b02f3e5:0x2b3c6bcda8025dec!8m2!3d11.9296264!4d-85.9526062!16s%2Fg%2F11c0phhbzd?entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D';
    public const TRIPADVISOR_URL = 'https://www.tripadvisor.com/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html';

    /**
     * @return array<int, array{author: string, rating: string, date: string, summary: string}>
     */
    public static function googleMapsReviews(): array
    {
        return [
            [
                'author' => 'Jamie Lackey',
                'rating' => '5 / 5',
                'date' => 'Recent · Google Maps',
                'summary' => 'Robert our server was amazing. His recommendations on wine and our steak choice were perfect. His service was impeccable. Beyond five stars. The food here is excellent. Best steak we have had on our many trips to Nicaragua.',
            ],
            [
                'author' => 'Alex Glendinning',
                'rating' => '5 / 5',
                'date' => 'Recent · Google Maps',
                'summary' => 'A great steakhouse perfect for an evening meal. We shared 2 starters and 2 mains between 2 people and the portions were so big we couldn’t finish it. The chorizo and the churrasco steak were both incredible, would highly recommend.',
            ],
            [
                'author' => 'Alicia M',
                'rating' => '5 / 5',
                'date' => 'Google Maps',
                'summary' => 'I came here twice the week I was visiting Granada, once for dinner and once for lunch. The service and food were impeccable. I had the Filete de Jalapeño, Chorizo made in house, and Vigorón. I recommend all three!',
            ],
            [
                'author' => 'Myroslava Grygorachyk',
                'rating' => '5 / 5',
                'date' => 'Google Maps',
                'summary' => 'What an elegant beautiful restaurant in the middle of Granada’s chaos! We had Ceviche and Vigoron Granadino as entradas and both were exceptionally delicious. The Filete de Pescado en Salsa Menier and Filete a la Pimienta were very tasty as well.',
            ],
            [
                'author' => 'Gábor Kovács',
                'rating' => '5 / 5',
                'date' => 'Recent · Google Maps',
                'summary' => 'Very tasty fish dish, not only steak served here. Byron was our helpful waiter.',
            ],
        ];
    }

    /**
     * @return array<int, array{title: string, author: string, rating: string, date: string, summary: string}>
     */
    public static function tripadvisorReviews(): array
    {
        return [
            [
                'title' => 'Great meal, flavors, and service',
                'author' => 'Lorraine J',
                'rating' => '5 / 5',
                'date' => 'March 2026 · Tripadvisor',
                'summary' => 'After a long day exploring Granada, this was a fantastic stop. The grilled platter was full of flavor — perfectly cooked meats, smoky corn, potatoes, and plantains served sizzling hot right at the table. The atmosphere feels authentic and lively, and the service was excellent.',
            ],
            [
                'title' => 'It’s all about the meat here',
                'author' => 'BBVeniceFL',
                'rating' => '4 / 5',
                'date' => 'June 2026 · Tripadvisor',
                'summary' => 'This restaurant is famous for its meat, and that is for a reason. Make sure you come hungry, as the portions are generous. This is a large, open restaurant with the grill visible. We started with the house made chorizo, which was flavorful and perfectly cooked. The meats were also perfectly cooked as ordered.',
            ],
            [
                'title' => 'Best fillets ever',
                'author' => 'Hangi_59',
                'rating' => '5 / 5',
                'date' => 'April 2026 · Tripadvisor',
                'summary' => 'Super tomato soup, gorgeous Ceviche and best beef fillets in the country.',
            ],
            [
                'title' => 'Excellent service and dishes',
                'author' => 'Élizabeth M',
                'rating' => '5 / 5',
                'date' => 'July 2026 · Tripadvisor',
                'summary' => 'Excellent service. Our dishes were excellent.',
            ],
        ];
    }
}
