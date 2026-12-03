<?php

declare(strict_types=1);

use App\Data\PressData;
use App\Data\ReviewsData;
use App\Support\Html;

/**
 * @var array<string, string> $siteConfig
 */
$currentPath = '/granada';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$mapsUrl = $siteConfig['google_maps_url'] ?? ReviewsData::GOOGLE_MAPS_PLACE_URL;
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Granada, Nicaragua</span>
    </nav>
    <p class="eyebrow">Historic Center · Destination Guide</p>
    <h1>Dining in Granada, Nicaragua</h1>
    <p class="page-hero-lead">
      Located on Av. la Sirena beside Granada Cathedral, Restaurante El Zaguán places you
      at the center of Nicaragua’s historic colonial city.
    </p>
  </section>

  <section class="granada-band">
    <div class="granada-band-photo">
      <picture>
        <source srcset="https://elzaguangranada.com/assets/media/authentic/ta-courtyard-arches-1200w.webp" type="image/webp">
        <img src="https://elzaguangranada.com/assets/media/authentic/ta-courtyard-arches-1200w.jpg"
             alt="Colonial courtyard with arches and wooden tables at Restaurante El Zaguán in Granada, Nicaragua" width="1200" height="1600">
      </picture>
    </div>
    <div class="granada-band-copy">
      <p class="kicker kicker-light">Beside the Cathedral</p>
      <h2>Colonial streets, local gastronomy, and warm evenings.</h2>
      <p>
        Granada’s historic center is known for its colorful colonial facades, central
        plazas, and walkable streets surrounding the Cathedral. Stopping at El Zaguán
        connects a day of sightseeing with grilled meats and traditional Nicaraguan plates.
      </p>
      <div class="hero-actions">
        <a class="button button-light" href="<?= Html::safeHref($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Open in Google Maps <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
        <a class="button button-outline-light" href="https://elzaguangranada.com/journal/dining-guide-granada-nicaragua/">Read Traveler Dining Guide <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </div>
    </div>
  </section>

  <section class="editorial-section editorial-section--deep">
    <div class="intro-layout">
      <div class="section-label"><span>01</span> 2027 Recognition</div>
      <div>
        <p class="kicker">Lonely Planet · Best in Travel 2027</p>
        <h2>Granada named among the world’s top 50 destinations for 2027.</h2>
      </div>
      <div class="intro-prose">
        <p>
          Travel specialists at <strong>Lonely Planet</strong> selected Granada, Nicaragua
          for the <strong>Best in Travel 2027</strong> list of top global destinations, an
          award received by <strong>CATA Centroamérica</strong>.
        </p>
        <p>
          As visitors explore Granada’s colonial plazas, cathedral, and lakefront,
          Restaurante El Zaguán welcomes travelers beside the Cathedral with traditional
          Nicaraguan cuisine and charcoal-grilled steaks—certified under the regional
          <strong>SICCS</strong> standard by SITCA and CATA Centroamérica.
        </p>
        <a class="line-link" href="<?= Html::safeHref(PressData::BEST_IN_TRAVEL_URL) ?>" target="_blank" rel="noopener noreferrer">Best in Travel Magazine <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
      </div>
    </div>
  </section>

  <section class="editorial-section">
    <div class="grill-pillars" style="border-top-color: var(--line); margin-top: 0;">
      <article style="border-right-color: var(--line);">
        <span style="color: var(--copper);">01</span>
        <h3>Colonial Heritage</h3>
        <p>Explore the plazas, historic churches, and architecture of Granada’s central district before or after your meal.</p>
      </article>
      <article style="border-right-color: var(--line);">
        <span style="color: var(--copper);">02</span>
        <h3>Nicaraguan Food Culture</h3>
        <p>Experience staples like Vigorón Granadino, house chorizo, churrasco, and Pío V in a family-run dining room.</p>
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
