<?php

declare(strict_types=1);

use App\Data\ReviewsData;
use App\Support\Html;

/**
 * @var array<string, string> $siteConfig
 */
$currentPath = '/guest-reviews';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';

$tripadvisorUrl = $siteConfig['tripadvisor_url'] ?? ReviewsData::TRIPADVISOR_URL;
$mapsUrl = $siteConfig['google_maps_url'] ?? ReviewsData::GOOGLE_MAPS_PLACE_URL;
$tripadvisorReviews = ReviewsData::tripadvisorReviews();
$googleReviews = ReviewsData::googleMapsReviews();
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Guest Reviews</span>
    </nav>
    <p class="eyebrow">Tripadvisor &amp; Google Maps</p>
    <h1>Guest Reviews</h1>
    <p class="page-hero-lead">
      Verified diner reviews in English from Google Maps and Tripadvisor, with direct
      links to both restaurant profiles.
    </p>
  </section>

  <section class="editorial-section">
    <div class="menu-category-header" style="margin-bottom: 32px;">
      <h2>Google Maps Reviews</h2>
      <a class="line-link" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">
        View Google Maps Place Card ↗
      </a>
    </div>

    <div class="journal-grid" style="padding: 0;">
      <?php foreach ($googleReviews as $gr): ?>
        <article class="journal-card">
          <div class="journal-meta" style="margin-bottom: 4px;">
            <span><?= Html::e($gr['date']) ?></span>
            <span><?= Html::e($gr['rating']) ?></span>
          </div>
          <h3><?= Html::e($gr['author']) ?></h3>
          <p>“<?= Html::e($gr['summary']) ?>”</p>
          <a class="line-link" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Read on Google Maps <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="editorial-section editorial-section--deep">
    <div class="menu-category-header" style="margin-bottom: 32px;">
      <h2>Tripadvisor Reviews</h2>
      <a class="line-link" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">
        View Full Tripadvisor Listing ↗
      </a>
    </div>

    <div class="journal-grid" style="padding: 0;">
      <?php foreach ($tripadvisorReviews as $rev): ?>
        <article class="journal-card">
          <div class="journal-meta" style="margin-bottom: 4px;">
            <span><?= Html::e($rev['date']) ?></span>
            <span><?= Html::e($rev['rating']) ?></span>
          </div>
          <h3><?= Html::e($rev['title']) ?></h3>
          <p>“<?= Html::e($rev['summary']) ?>”</p>
          <p style="font-size: 11px; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); flex: 0;">
            <strong><?= Html::e($rev['author']) ?></strong>
          </p>
          <a class="line-link" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">Read on Tripadvisor <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="hero-actions" style="margin-top: 40px;">
      <a class="button button-dark" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Open Google Maps Listing <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-outline" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">Open Tripadvisor <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
