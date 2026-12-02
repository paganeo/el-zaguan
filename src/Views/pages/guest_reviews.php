<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<string, string> $siteConfig
 */
$currentPath = '/guest-reviews';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$tripadvisorUrl = $siteConfig['tripadvisor_url'] ?? 'https://www.tripadvisor.es/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html';
$mapsUrl = $siteConfig['google_maps_url'] ?? 'https://www.google.com/maps/search/?api=1&query=11.93132936%2C-85.953472';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="/">Home</a><span>/</span><span>Guest Reviews</span>
    </nav>
    <p class="eyebrow">Independent Feedback</p>
    <h1>Guest Reviews</h1>
    <p class="page-hero-lead">
      Read independent reviews from travelers and Granada locals directly on external
      review platforms. We do not publish unverified or fabricated testimonials.
    </p>
  </section>

  <section class="editorial-section">
    <div class="reputation-events-band" style="border-top: 1px solid var(--line);">
      <div class="split-panel split-panel--cream">
        <p class="kicker">External Platform</p>
        <h2>Tripadvisor Reviews</h2>
        <p>
          Explore traveler photos, dining notes, and live ratings published directly by
          guests on Tripadvisorâ€™s Restaurante El ZaguÃ¡n profile.
        </p>
        <a class="button button-dark" href="<?= Html::safeHref($tripadvisorUrl) ?>" target="_blank" rel="noopener noreferrer">
          View on Tripadvisor â†—
        </a>
      </div>

      <div class="split-panel split-panel--ivory">
        <p class="kicker">Local Maps &amp; Feedback</p>
        <h2>Google Maps Reviews</h2>
        <p>
          Check current guest feedback, directions, and community photos on Google Maps
          for Av. la Sirena, Granada.
        </p>
        <a class="button button-dark" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">
          Open Google Maps â†—
        </a>
      </div>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
