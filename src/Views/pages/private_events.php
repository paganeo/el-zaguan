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
$currentPath = '/private-events';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$phone1 = $siteConfig['phone_primary'] ?? '+505 2552-2522';
$phone2 = $siteConfig['phone_secondary'] ?? '+505 8886-6099';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Private Dining &amp; Events</span>
    </nav>
    <p class="eyebrow">Gatherings &amp; Celebrations</p>
    <h1>Private Dining &amp; Events</h1>
    <p class="page-hero-lead">
      Coordinate family gatherings, milestone celebrations, business meals, and group
      dining at Restaurante El ZaguÃ¡n in the heart of Granada.
    </p>
  </section>

  <section class="editorial-section">
    <div class="reservations-grid">
      <div>
        <p class="kicker">Tailored Coordination</p>
        <h2 style="font-size: clamp(34px, 3.8vw, 52px); line-height: 1.05; margin-bottom: 20px;">
          Host your table in Granadaâ€™s historic center.
        </h2>
        <p class="reservations-lead">
          Whether you are organizing a family dinner, a business lunch, or a celebratory
          evening, our team will work with you directly to confirm seating availability
          and menu preferences.
        </p>
        <p style="font-size: 14px; color: var(--muted); margin-bottom: 28px;">
          Please submit your preferred date, estimated guest count, and occasion notes.
          Arrangements and availability are confirmed directly by restaurant staff.
        </p>
        <div class="phone-cards">
          <a class="phone-card" href="tel:<?= Html::e(preg_replace('/[^\d+]/', '', $phone1)) ?>">
            <span>Restaurant Phone</span>
            <strong><?= Html::e($phone1) ?></strong>
          </a>
          <a class="phone-card" href="tel:<?= Html::e(preg_replace('/[^\d+]/', '', $phone2)) ?>">
            <span>Direct Mobile</span>
            <strong><?= Html::e($phone2) ?></strong>
          </a>
        </div>
      </div>

      <div>
        <?php
        $inquiryType = 'private_event';
        $formAction = '/private-events';
        $submitLabel = 'Submit Event Inquiry';
        $showEventFields = true;
        require __DIR__ . '/../partials/inquiry_form.php';
        ?>
      </div>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
