<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<string, string> $siteConfig
 */
$currentPath = '/granada';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$mapsUrl = $siteConfig['google_maps_url'] ?? 'https://www.google.com/maps/search/?api=1&query=11.93132936%2C-85.953472';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Granada, Nicaragua</span>
    </nav>
    <p class="eyebrow">Historic Center Â· Destination Guide</p>
    <h1>Dining in Granada, Nicaragua</h1>
    <p class="page-hero-lead">
      Located on Av. la Sirena beside Granada Cathedral, Restaurante El ZaguÃ¡n places you
      at the center of Nicaraguaâ€™s historic colonial city.
    </p>
  </section>

  <section class="granada-band">
    <div class="granada-band-photo">
      <picture>
        <source srcset="https://elzaguangranada.com/assets/media/authentic/granada-cathedral-landmark-1200w.webp" type="image/webp">
        <img src="https://elzaguangranada.com/assets/media/authentic/granada-cathedral-landmark-1200w.jpg"
             alt="Granada Cathedral near Restaurante El ZaguÃ¡n in Granada, Nicaragua" width="1200" height="800">
      </picture>
    </div>
    <div class="granada-band-copy">
      <p class="kicker kicker-light">Beside the Cathedral</p>
      <h2>Colonial streets, local gastronomy, and warm evenings.</h2>
      <p>
        Granadaâ€™s historic center is known for its colorful colonial facades, central
        plazas, and walkable streets surrounding the Cathedral. Stopping at El ZaguÃ¡n
        connects a day of sightseeing with grilled meats and traditional Nicaraguan plates.
      </p>
      <div class="hero-actions">
        <a class="button button-light" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Open in Google Maps â†—</a>
        <a class="button button-outline-light" href="https://elzaguangranada.com/journal/dining-guide-granada-nicaragua">Read Traveler Dining Guide â†’</a>
      </div>
    </div>
  </section>

  <section class="editorial-section">
    <div class="grill-pillars" style="border-top-color: var(--line); margin-top: 0;">
      <article style="border-right-color: var(--line);">
        <span style="color: var(--copper);">01</span>
        <h3>Colonial Heritage</h3>
        <p>Explore the plazas, historic churches, and architecture of Granadaâ€™s central district before or after your meal.</p>
      </article>
      <article style="border-right-color: var(--line);">
        <span style="color: var(--copper);">02</span>
        <h3>Nicaraguan Food Culture</h3>
        <p>Experience staples like VigorÃ³n Granadino, house chorizo, churrasco, and PÃ­o V in a family-run dining room.</p>
      </article>
      <article>
        <span style="color: var(--copper);">03</span>
        <h3>Easy to Reach</h3>
        <p>Find us directly on Av. la Sirena on the east side of Granada Cathedral, or order local delivery via WhatsApp.</p>
      </article>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
