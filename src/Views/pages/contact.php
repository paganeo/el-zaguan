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
$whatsapp = $siteConfig['whatsapp_orders'] ?? '+505 8886-6099';
$whatsappUrl = Html::whatsappOrderUrl();
$hours = $siteConfig['opening_hours'] ?? 'Daily · 12:00 PM – 9:00 PM (12:00 – 21:00)';
$deliveryInfo = $siteConfig['delivery_info'] ?? 'Dine-in, takeaway, and local delivery available (30–90 min estimated delivery, starting from US$ 0.75).';
$mapsUrl = $siteConfig['google_maps_url'] ?? \App\Data\ReviewsData::GOOGLE_MAPS_PLACE_URL;
$wazeUrl = $siteConfig['waze_url'] ?? 'https://waze.com/ul?ll=11.9296264,-85.9526062&navigate=yes';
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

  <section class="editorial-section" id="directions">
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 44px; padding-bottom: 36px; border-bottom: 1px solid var(--line);">
      <div>
        <h2 style="font-size: 22px; margin-bottom: 8px;">Is El Zaguán open for lunch and dinner?</h2>
        <p style="font-size: 14px; line-height: 1.65; color: #4A453E; margin: 0;">
          Yes. Restaurante El Zaguán is open daily from 12:00 PM to 9:00 PM (12:00 – 21:00) for both lunch and dinner in Granada, Nicaragua.
        </p>
      </div>
      <div>
        <h2 style="font-size: 22px; margin-bottom: 8px;">How do I request a table?</h2>
        <p style="font-size: 14px; line-height: 1.65; color: #4A453E; margin: 0;">
          Use our <a class="inline-link" href="#ez-reserve-modal" data-open-reserve>online reservation request form</a> or call <?= Html::e($phone1) ?> / <?= Html::e($phone2) ?>. Table reservations are separate from takeaway or delivery orders, which are placed via <a class="inline-link" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>.
        </p>
      </div>
      <div>
        <h2 style="font-size: 22px; margin-bottom: 8px;">When is my reservation confirmed?</h2>
        <p style="font-size: 14px; line-height: 1.65; color: #4A453E; margin: 0;">
          Submitting the online form sends a table request—it is not an instant booking. Your reservation is confirmed only after our host staff reviews and accepts your request and follows up with you.
        </p>
      </div>
      <div>
        <h2 style="font-size: 22px; margin-bottom: 8px;">How do I get there from Central Park?</h2>
        <p style="font-size: 14px; line-height: 1.65; color: #4A453E; margin: 0;">
          From Granada’s Central Park (Parque Central Colón), walk past the Cathedral to Av. la Sirena on the Cathedral’s east side. You can also open our verified pin on <a class="inline-link" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Google Maps</a> or <a class="inline-link" href="<?= Html::safeHref($wazeUrl) ?>" target="_blank" rel="noopener noreferrer">Waze</a>.
        </p>
      </div>
    </div>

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

    <div id="privacy" style="margin-top: 48px; padding-top: 32px; border-top: 1px solid var(--line); max-width: 820px;">
      <p class="kicker">Publisher &amp; Privacy Notice</p>
      <h2 style="font-size: 26px; margin-bottom: 10px;">Who publishes this site and how guest data is handled</h2>
      <p style="font-size: 14px; line-height: 1.7; color: #4A453E; margin: 0 0 10px;">
        This website is published by <strong>Restaurante El Zaguán</strong> (Av. la Sirena, east side of Granada Cathedral, Granada, Nicaragua; <?= Html::e($phone1) ?> / <?= Html::e($phone2) ?>).
      </p>
      <p style="font-size: 14px; line-height: 1.7; color: #4A453E; margin: 0;">
        Information submitted through the reservation request or contact/event forms is used solely by restaurant staff to review and coordinate your request; reservation records are purged 90 days after the requested date. Public pages load Google Tag Manager (GTM-P7TWPR3Q) and Google Fonts, and no payment cards or public user accounts are processed on this website.
      </p>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
