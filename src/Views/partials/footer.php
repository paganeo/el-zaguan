<?php

declare(strict_types=1);

use App\Data\ReviewsData;
use App\Support\Html;

/**
 * @var array<string, string> $siteConfig
 */
$whatsappUrl = Html::whatsappOrderUrl();
$instagramUrl = $siteConfig['instagram_url'] ?? 'https://www.instagram.com/elzaguan_granada/';
$facebookUrl = $siteConfig['facebook_url'] ?? 'https://www.facebook.com/ElZaguanNic';
$tripadvisorUrl = $siteConfig['tripadvisor_url'] ?? ReviewsData::TRIPADVISOR_URL;
$mapsUrl = $siteConfig['google_maps_url'] ?? ReviewsData::GOOGLE_MAPS_PLACE_URL;
$phone1 = $siteConfig['phone_primary'] ?? '+505 2552-2522';
$phone2 = $siteConfig['phone_secondary'] ?? '+505 8886-6099';
?>
<footer class="site-footer">
  <div class="footer-grid">
    <div class="footer-brand-col">
      <a class="brand footer-brand" href="<?= Html::e(Html::url('/')) ?>" aria-label="Restaurante El Zaguán, home">
        <img class="brand-logo footer-brand-logo" src="<?= Html::e(Html::asset('/assets/brand/el-zaguan-logo-horizontal.svg')) ?>" alt="El Zaguán — De las brasas al plato" width="210" height="66">
      </a>
      <p class="footer-tagline">
        Family-owned steakhouse and Nicaraguan kitchen beside Granada Cathedral since 2001.
      </p>
      <p class="footer-address">
        <i data-lucide="map-pin" class="icon" aria-hidden="true"></i> <?= Html::e($siteConfig['address'] ?? 'Av. la Sirena, Granada, Nicaragua (east side of Granada Cathedral)') ?><br>
        <i data-lucide="phone" class="icon" aria-hidden="true"></i> <a href="tel:<?= Html::e(preg_replace('/[^\d+]/', '', $phone1)) ?>"><?= Html::e($phone1) ?></a> ·
        <a href="tel:<?= Html::e(preg_replace('/[^\d+]/', '', $phone2)) ?>"><?= Html::e($phone2) ?></a>
      </p>
    </div>

    <div class="footer-col">
      <h3>Culinary</h3>
      <ul>
        <li><a href="<?= Html::e(Html::url('/menu')) ?>">Our Menu</a></li>
        <li><a href="<?= Html::e(Html::url('/steaks-and-grill')) ?>">Steaks &amp; The Grill</a></li>
        <li><a href="<?= Html::e(Html::url('/beverages')) ?>">Beverages &amp; Bar</a></li>
        <li><a href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>The House</h3>
      <ul>
        <li><a href="<?= Html::e(Html::url('/our-story')) ?>">Our Story</a></li>
        <li><a href="<?= Html::e(Html::url('/granada')) ?>">Granada, Nicaragua</a></li>
        <li><a href="<?= Html::e(Html::url('/guest-reviews')) ?>">Guest Reviews</a></li>
        <li><a href="<?= Html::e(Html::url('/journal')) ?>">Editorial Journal</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>Hospitality</h3>
      <ul>
          <li><a href="#ez-reserve-modal" data-open-reserve>Request a Table</a></li>
        <li><a href="<?= Html::e(Html::url('/private-events')) ?>">Private Dining &amp; Events</a></li>
        <li><a href="<?= Html::e(Html::url('/catering')) ?>">Catering</a></li>
        <li><a href="<?= Html::e(Html::url('/contact')) ?>">Location &amp; Contact</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="footer-social">
      <a href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">Tripadvisor <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
      <a href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Google Maps <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
      <a href="<?= Html::safeHref($instagramUrl) ?>" target="_blank" rel="noopener noreferrer">Instagram <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
      <a href="<?= Html::safeHref($facebookUrl) ?>" target="_blank" rel="noopener noreferrer">Facebook <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
      <a href="<?= Html::e(Html::url('/contact/#privacy')) ?>">Privacy Notice</a>
      <a href="<?= Html::e(Html::url('/staff/login')) ?>">Staff Portal</a>
    </div>
    <p>© <?= date('Y') ?> Restaurante El Zaguán · Granada, Nicaragua</p>
  </div>
</footer>
<?php require __DIR__ . '/reservation_modal.php'; ?>
