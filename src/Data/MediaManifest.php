<?php

declare(strict_types=1);

namespace App\Data;

/**
 * Authorized media assets verified for Restaurante El Zaguan.
 * Generated background textures are kept strictly separate and never
 * presented as authentic restaurant dishes, staff, events, or interiors.
 */
final class MediaManifest
{
    /**
     * @return array<int, array{
     *   id: string,
     *   title: string,
     *   caption: string,
     *   alt: string,
     *   date: string,
     *   source_url: string,
     *   webp_1200: string,
     *   webp_800: string,
     *   jpg_1200: string,
     *   jpg_800: string,
     *   width: int,
     *   height: int
     * }>
     */
    public static function galleryPhotos(): array
    {
        return [
            [
                'id' => 'steak-dining-jul-2026',
                'title' => 'Grilled Steak & Flor de Caña Pairing',
                'caption' => 'From the July 12, 2026 Instagram feature: a plated steak dish served with reduction sauce and Flor de Caña.',
                'alt' => 'Guest dining on a plated grilled steak medallion in rich brown reduction sauce beside a Flor de Caña glass at Restaurante El Zaguán',
                'date' => '2026-07-12',
                'source_url' => 'https://www.instagram.com/elzaguan_granada/p/Datb6AfDpvo/',
                'webp_1200' => '/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-1200w.webp',
                'webp_800' => '/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-800w.webp',
                'jpg_1200' => '/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-1200w.jpg',
                'jpg_800' => '/assets/media/authentic/el-zaguan-steak-dining-2026-07-12-800w.jpg',
                'width' => 1200,
                'height' => 928,
            ],
            [
                'id' => 'steak-overhead-jul-2026',
                'title' => 'House Steak Presentation',
                'caption' => 'Overhead view of a signature steak plate from Restaurante El Zaguán in Granada.',
                'alt' => 'Overhead close-up of a plated grilled steak dish in reduction sauce on a white plate at Restaurante El Zaguán',
                'date' => '2026-07-12',
                'source_url' => 'https://www.instagram.com/elzaguan_granada/p/Datb6AfDpvo/',
                'webp_1200' => '/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-1200w.webp',
                'webp_800' => '/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-800w.webp',
                'jpg_1200' => '/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-1200w.jpg',
                'jpg_800' => '/assets/media/authentic/el-zaguan-steak-overhead-2026-07-12-800w.jpg',
                'width' => 1200,
                'height' => 933,
            ],
            [
                'id' => 'football-event-jul-2026',
                'title' => 'Match Nights at El Zaguán',
                'caption' => 'Promotional artwork for live football screenings with grilled food and cold drinks behind Granada Cathedral.',
                'alt' => 'Restaurante El Zaguán promotional graphic inviting guests to watch live football matches with grilled food and drinks',
                'date' => '2026-07-11',
                'source_url' => 'https://www.instagram.com/elzaguan_granada/p/DarFprUuk4M/',
                'webp_1200' => '/assets/media/authentic/el-zaguan-football-event-2026-07-11-1200w.webp',
                'webp_800' => '/assets/media/authentic/el-zaguan-football-event-2026-07-11-800w.webp',
                'jpg_1200' => '/assets/media/authentic/el-zaguan-football-event-2026-07-11-1200w.jpg',
                'jpg_800' => '/assets/media/authentic/el-zaguan-football-event-2026-07-11-800w.jpg',
                'width' => 1080,
                'height' => 1080,
            ],
        ];
    }

    /**
     * Reels that were visible via MSE blob streams in the unauthenticated session
     * or gated by age restriction. Linked cleanly to their official Instagram posts
     * until the owner supplies unedited original MP4/image files.
     *
     * @return array<int, array{title: string, date: string, url: string, status: string}>
     */
    public static function pendingOwnerReels(): array
    {
        return [
            [
                'title' => 'Grilled Steak — "Huiz" Cut',
                'date' => '2026-05-24',
                'url' => 'https://www.instagram.com/elzaguan_granada/reel/DYvFjHSP194/',
                'status' => 'Watch on Instagram (original MP4 & audio rights pending owner delivery)',
            ],
            [
                'title' => 'Colonial Courtyard & Dining Room',
                'date' => '2026-06-21',
                'url' => 'https://www.instagram.com/elzaguan_granada/reel/DZ3JexRPWK2/',
                'status' => 'Watch on Instagram (original MP4 & audio rights pending owner delivery)',
            ],
            [
                'title' => "Father's Day Rum Toast",
                'date' => '2026-06-23',
                'url' => 'https://www.instagram.com/elzaguan_granada/reel/DZ72NlLuWjz/',
                'status' => 'Watch on Instagram (original MP4 & audio rights pending owner delivery)',
            ],
            [
                'title' => "Father's Day Tribute at the Bar",
                'date' => '2026-06-23',
                'url' => 'https://www.instagram.com/elzaguan_granada/reel/DZ7lQWCOIGq/',
                'status' => 'Watch on Instagram (original MP4 & audio rights pending owner delivery)',
            ],
            [
                'title' => 'National Rum Day with Flor de Caña',
                'date' => '2026-08-14',
                'url' => 'https://www.instagram.com/elzaguan_granada/reel/DcCXx60HaVf/',
                'status' => 'Watch on Instagram (original MP4 & audio rights pending owner delivery)',
            ],
            [
                'title' => 'Fiestas Hípicas & Live Music',
                'date' => '2026-08-15',
                'url' => 'https://www.instagram.com/elzaguan_granada/reel/DcEZlx3judh/',
                'status' => 'Watch on Instagram (original MP4 & audio rights pending owner delivery)',
            ],
        ];
    }
}
