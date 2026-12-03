<?php

declare(strict_types=1);

use App\Data\PressData;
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
$pressMentions = PressData::mentions();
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

  <section class="editorial-section">
    <div class="menu-category-header" style="margin-bottom: 24px;">
      <h2>International Press &amp; Travel Guides</h2>
      <a class="line-link" href="https://elzaguangranada.com/our-story/#press">Our Story &amp; Milestones <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
    </div>
    <?php foreach ($pressMentions as $press): ?>
      <article class="menu-item-row">
        <div>
          <div class="menu-item-title">
            <h3><a href="<?= Html::safeHref($press['url']) ?>" target="_blank" rel="noopener noreferrer"><?= Html::e($press['publication']) ?> — <?= Html::e($press['title']) ?></a></h3>
            <span class="tag-featured"><?= Html::e($press['year']) ?></span>
          </div>
          <p><?= Html::e($press['summary']) ?></p>
        </div>
        <span class="menu-item-price" style="font-size: 14px; font-family: var(--font-sans);">
          <a class="line-link" href="<?= Html::safeHref($press['url']) ?>" target="_blank" rel="noopener noreferrer">Read <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
        </span>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
