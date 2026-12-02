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

$tripadvisorUrl = $siteConfig['tripadvisor_url'] ?? 'https://www.tripadvisor.es/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html';
$mapsUrl = $siteConfig['google_maps_url'] ?? 'https://www.google.com/maps/search/?api=1&query=11.93132936%2C-85.953472';
$tripadvisorReviews = ReviewsData::tripadvisorReviews();
$googleHighlights = ReviewsData::googleMapsHighlights();
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Guest Reviews</span>
    </nav>
    <p class="eyebrow">Tripadvisor &amp; Google Maps</p>
    <h1>Guest Reviews</h1>
    <p class="page-hero-lead">
      Verified diner reviews from Tripadvisor and public feedback highlights from Google Maps,
      with direct links to both platforms.
    </p>
  </section>

  <section class="editorial-section">
    <div class="menu-category-header" style="margin-bottom: 32px;">
      <h2>Tripadvisor Reviews</h2>
      <a class="line-link" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">
        View Full Tripadvisor Listing ↗
      </a>
    </div>

    <div class="grill-pillars" style="border-top-color: var(--line); margin-top: 0;">
      <?php foreach ($tripadvisorReviews as $rev): ?>
        <article style="border-right-color: var(--line);">
          <span style="color: var(--copper); font-size: 11px; letter-spacing: .16em; text-transform: uppercase;">Tripadvisor · <?= Html::e($rev['date']) ?></span>
          <h3 style="font-size: 28px; margin: 18px 0 12px;"><?= Html::e($rev['title']) ?></h3>
          <p style="color: #4A453E; font-size: 14px; margin-bottom: 18px;">“<?= Html::e($rev['summary']) ?>”</p>
          <p style="font-size: 11px; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); margin-bottom: 12px;">
            <strong><?= Html::e($rev['author']) ?></strong> · <?= Html::e($rev['location']) ?>
          </p>
          <a class="line-link" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">Read on Tripadvisor ↗</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="editorial-section editorial-section--deep">
    <div class="menu-category-header" style="margin-bottom: 32px;">
      <h2>Google Maps Feedback</h2>
      <a class="line-link" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">
        Read Reviews on Google Maps ↗
      </a>
    </div>

    <div class="grill-pillars" style="border-top-color: var(--line); margin-top: 0;">
      <?php foreach ($googleHighlights as $gh): ?>
        <article style="border-right-color: var(--line);">
          <span style="color: var(--copper); font-size: 11px; letter-spacing: .16em; text-transform: uppercase;">Google Maps</span>
          <h3 style="font-size: 28px; margin: 18px 0 12px;"><?= Html::e($gh['topic']) ?></h3>
          <p style="color: #4A453E; font-size: 14px;"><?= Html::e($gh['summary']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="hero-actions" style="margin-top: 40px;">
      <a class="button button-dark" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">Open Tripadvisor ↗</a>
      <a class="button button-outline" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Open Google Maps ↗</a>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
