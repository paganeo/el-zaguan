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
$currentPath = '/catering';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$phone1 = $siteConfig['phone_primary'] ?? '+505 2552-2522';
$phone2 = $siteConfig['phone_secondary'] ?? '+505 8886-6099';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Catering</span>
    </nav>
    <p class="eyebrow">Off-Site &amp; Group Service</p>
    <h1>Catering Inquiries</h1>
    <p class="page-hero-lead">
      Bring the flavors of El ZaguÃ¡nâ€™s grilled meats and Nicaraguan dishes to your
      family celebration, reception, or corporate gathering in Granada.
    </p>
  </section>

  <section class="editorial-section">
    <div class="reservations-grid">
      <div>
        <p class="kicker">Possible Formats</p>
        <h2 style="font-size: clamp(34px, 3.8vw, 52px); line-height: 1.05; margin-bottom: 20px;">
          Custom menus coordinated directly with our kitchen.
        </h2>
        <p class="reservations-lead">
          Every catering request is quoted and planned individually based on your guest
          count, preferred dishes, and event logistics.
        </p>
        <ul style="padding-left: 18px; color: var(--muted); font-size: 14px; line-height: 1.8; margin-bottom: 28px;">
          <li>Family gatherings and milestone celebrations</li>
          <li>Corporate lunches and institutional meetings</li>
          <li>Custom grilled meat trays, starters, and Nicaraguan desserts</li>
        </ul>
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
        $inquiryType = 'catering';
        $formAction = '/catering';
        $submitLabel = 'Request Catering Information';
        $showEventFields = true;
        require __DIR__ . '/../partials/inquiry_form.php';
        ?>
      </div>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
