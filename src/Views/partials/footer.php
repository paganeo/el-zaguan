<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<string, string> $siteConfig
 */
$whatsappUrl = $siteConfig['whatsapp_order_url'] ?? 'https://api.whatsapp.com/send?phone=50584636975';
$instagramUrl = $siteConfig['instagram_url'] ?? 'https://www.instagram.com/elzaguan_granada/';
$facebookUrl = $siteConfig['facebook_url'] ?? 'https://www.facebook.com/ElZaguanNic';
$tripadvisorUrl = $siteConfig['tripadvisor_url'] ?? 'https://www.tripadvisor.es/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html';
$mapsUrl = $siteConfig['google_maps_url'] ?? 'https://www.google.com/maps/search/?api=1&query=11.93132936%2C-85.953472';
$phone1 = $siteConfig['phone_primary'] ?? '+505 2552-2522';
$phone2 = $siteConfig['phone_secondary'] ?? '+505 8886-6099';
?>
<footer class="site-footer">
  <div class="footer-grid">
    <div class="footer-brand-col">
      <a class="brand footer-brand" href="https://elzaguangranada.com/">
        <span class="brand-mark">Z</span>
        <span class="brand-name">El Zaguán</span>
        <span class="brand-place">Granada · Nicaragua</span>
      </a>
      <p class="footer-tagline">
        Family-owned steakhouse and Nicaraguan kitchen beside Granada Cathedral since 2001.
      </p>
      <p class="footer-address">
        <?= Html::e($siteConfig['address'] ?? 'Av. la Sirena, Granada, Nicaragua (east side of Granada Cathedral)') ?><br>
        <a href="tel:<?= Html::e(preg_replace('/[^\d+]/', '', $phone1)) ?>"><?= Html::e($phone1) ?></a> ·
        <a href="tel:<?= Html::e(preg_replace('/[^\d+]/', '', $phone2)) ?>"><?= Html::e($phone2) ?></a>
      </p>
    </div>

    <div class="footer-col">
      <h3>Culinary</h3>
      <ul>
        <li><a href="https://elzaguangranada.com/menu">Our Menu</a></li>
        <li><a href="https://elzaguangranada.com/steaks-and-grill">Steaks &amp; The Grill</a></li>
        <li><a href="https://elzaguangranada.com/drinks-and-desserts">Drinks &amp; Desserts</a></li>
        <li><a href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp ↗</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>The House</h3>
      <ul>
        <li><a href="https://elzaguangranada.com/our-story">Our Story</a></li>
        <li><a href="https://elzaguangranada.com/granada">Granada, Nicaragua</a></li>
        <li><a href="https://elzaguangranada.com/guest-reviews">Guest Reviews</a></li>
        <li><a href="https://elzaguangranada.com/journal">Editorial Journal</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>Hospitality</h3>
      <ul>
        <li><a href="https://elzaguangranada.com/#reservations">Request a Table</a></li>
        <li><a href="https://elzaguangranada.com/private-events">Private Dining &amp; Events</a></li>
        <li><a href="https://elzaguangranada.com/catering">Catering</a></li>
        <li><a href="https://elzaguangranada.com/contact">Location &amp; Contact</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="footer-social">
      <a href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">Tripadvisor ↗</a>
      <a href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Google Maps ↗</a>
      <a href="<?= Html::safeHref($instagramUrl) ?>" target="_blank" rel="noopener noreferrer">Instagram ↗</a>
      <a href="<?= Html::safeHref($facebookUrl) ?>" target="_blank" rel="noopener noreferrer">Facebook ↗</a>
      <a href="https://elzaguangranada.com/staff/login">Staff Portal</a>
    </div>
    <p>© <?= date('Y') ?> Restaurante El Zaguán · Granada, Nicaragua</p>
  </div>
</footer>
