<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var string $csrfToken
 * @var int $formRenderedAt
 * @var array<string, string> $inquiryErrors
 * @var array<string, string> $inquiryOld
 * @var bool $inquirySubmitted
 * @var string|null $inquiryRateError
 * @var array<string, string> $siteConfig
 */
$currentPath = '/contact';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';

$address = $siteConfig['address'] ?? 'Av. la Sirena, Granada, Nicaragua (east side of Granada Cathedral)';
$phone1 = $siteConfig['phone_primary'] ?? '+505 2552-2522';
$phone2 = $siteConfig['phone_secondary'] ?? '+505 8886-6099';
$whatsapp = $siteConfig['whatsapp_orders'] ?? '+505 8463-6975';
$whatsappUrl = $siteConfig['whatsapp_order_url'] ?? 'https://api.whatsapp.com/send?phone=50584636975';
$hours = $siteConfig['opening_hours'] ?? 'Hours are confirmed directly by phone (+505 2552-2522) or WhatsApp.';
$deliveryInfo = $siteConfig['delivery_info'] ?? 'Dine-in, takeaway, and local delivery available (30–90 min estimated delivery, starting from US$ 0.75).';
$mapsUrl = $siteConfig['google_maps_url'] ?? 'https://www.google.com/maps/search/?api=1&query=11.93132936%2C-85.953472';
$wazeUrl = $siteConfig['waze_url'] ?? 'https://waze.com/ul?ll=11.93132936,-85.953472&navigate=yes';
$tripadvisorUrl = $siteConfig['tripadvisor_url'] ?? 'https://www.tripadvisor.es/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html';
$instagramUrl = $siteConfig['instagram_url'] ?? 'https://www.instagram.com/elzaguan_granada/';
$facebookUrl = $siteConfig['facebook_url'] ?? 'https://www.facebook.com/ElZaguanNic';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Location &amp; Contact</span>
    </nav>
    <p class="eyebrow">Av. la Sirena · Granada, Nicaragua</p>
    <h1>Location &amp; Contact</h1>
    <p class="page-hero-lead">
      Find us on the east side of Granada Cathedral. Call directly for reservations,
      message us below, or open turn-by-turn directions.
    </p>
  </section>

  <section class="editorial-section">
    <div class="reservations-grid">
      <div>
        <div class="details-list" style="border-top: 1px solid var(--line);">
          <div class="detail-row" style="display:grid; grid-template-columns: 120px 1fr; gap:20px; padding:18px 0; border-bottom:1px solid var(--line);">
            <span style="font-size:10px; font-weight:600; letter-spacing:.16em; text-transform:uppercase; color:var(--copper);">Address</span>
            <p style="margin:0; font-family:var(--font-display); font-size:19px;"><?= Html::e($address) ?></p>
          </div>
          <div class="detail-row" style="display:grid; grid-template-columns: 120px 1fr; gap:20px; padding:18px 0; border-bottom:1px solid var(--line);">
            <span style="font-size:10px; font-weight:600; letter-spacing:.16em; text-transform:uppercase; color:var(--copper);">Phones</span>
            <p style="margin:0; font-family:var(--font-display); font-size:19px;">
              <a class="inline-link" href="tel:<?= Html::e(preg_replace('/[^\d+]/', '', $phone1)) ?>"><?= Html::e($phone1) ?></a> ·
              <a class="inline-link" href="tel:<?= Html::e(preg_replace('/[^\d+]/', '', $phone2)) ?>"><?= Html::e($phone2) ?></a>
            </p>
          </div>
          <div class="detail-row" style="display:grid; grid-template-columns: 120px 1fr; gap:20px; padding:18px 0; border-bottom:1px solid var(--line);">
            <span style="font-size:10px; font-weight:600; letter-spacing:.16em; text-transform:uppercase; color:var(--copper);">WhatsApp</span>
            <p style="margin:0; font-family:var(--font-display); font-size:19px;">
              <a class="inline-link" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">
                <?= Html::e($whatsapp) ?> (Takeaway &amp; Delivery) ↗
              </a>
            </p>
          </div>
          <div class="detail-row" style="display:grid; grid-template-columns: 120px 1fr; gap:20px; padding:18px 0; border-bottom:1px solid var(--line);">
            <span style="font-size:10px; font-weight:600; letter-spacing:.16em; text-transform:uppercase; color:var(--copper);">Service</span>
            <p style="margin:0; font-family:var(--font-display); font-size:19px;"><?= Html::e($deliveryInfo) ?></p>
          </div>
          <div class="detail-row" style="display:grid; grid-template-columns: 120px 1fr; gap:20px; padding:18px 0; border-bottom:1px solid var(--line);">
            <span style="font-size:10px; font-weight:600; letter-spacing:.16em; text-transform:uppercase; color:var(--copper);">Hours</span>
            <p style="margin:0; font-family:var(--font-display); font-size:19px;"><?= Html::e($hours) ?></p>
          </div>
          <div class="detail-row" style="display:grid; grid-template-columns: 120px 1fr; gap:20px; padding:18px 0; border-bottom:1px solid var(--line);">
            <span style="font-size:10px; font-weight:600; letter-spacing:.16em; text-transform:uppercase; color:var(--copper);">Profiles</span>
            <p style="margin:0; font-family:var(--font-display); font-size:19px;">
              <a class="inline-link" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">Tripadvisor <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a> ·
              <a class="inline-link" href="<?= Html::safeHref($instagramUrl) ?>" target="_blank" rel="noopener noreferrer">Instagram <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a> ·
              <a class="inline-link" href="<?= Html::safeHref($facebookUrl) ?>" target="_blank" rel="noopener noreferrer">Facebook <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
            </p>
          </div>
        </div>

        <div class="hero-actions" style="margin-top: 28px;">
          <a class="button button-dark" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Google Maps <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
          <a class="button button-outline" href="<?= Html::safeHref($wazeUrl) ?>" target="_blank" rel="noopener noreferrer">Waze Directions <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
        </div>
      </div>

      <div>
        <?php
        $inquiryType = 'contact';
        $formAction = '/contact';
        $submitLabel = 'Send Message';
        $showEventFields = false;
        require dirname(__DIR__) . '/partials/inquiry_form.php';
        ?>
      </div>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
