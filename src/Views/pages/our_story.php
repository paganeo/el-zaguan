<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<int, array<string, mixed>> $timelineEvents
 * @var array<string, string> $siteConfig
 */
$currentPath = '/our-story';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Our Story</span>
    </nav>
    <p class="eyebrow">Family Hospitality · Since 2001</p>
    <h1>Our Story</h1>
    <p class="page-hero-lead">
      A family-owned restaurant beside Granada Cathedral, dedicated to grilled meats,
      Nicaraguan culinary tradition, and unhurried hospitality.
    </p>
  </section>

  <section class="editorial-section">
    <div class="intro-layout">
      <div class="section-label"><span>01</span> Beginnings</div>
      <div>
        <p class="kicker">Av. la Sirena, Granada</p>
        <h2>Built around family dining and the Nicaraguan table.</h2>
      </div>
      <div class="intro-prose">
        <p>
          Opened in 2001 on the east side of Granada Cathedral, Restaurante El Zaguán was
          established as a family restaurant where guests could gather over grilled cuts
          and familiar Nicaraguan flavors.
        </p>
        <p>
          Over the years, the restaurant has remained true to that founding focus—welcoming
          Granada families, local regulars, and travelers discovering Nicaragua’s oldest
          colonial city.
        </p>
      </div>
    </div>
  </section>

  <section class="story-band">
    <div class="story-band-grid">
      <div>
        <div class="section-label section-label--light"><span>02</span> Timeline</div>
        <h2 style="margin-top: 18px;">Milestones of the house.</h2>
        <p>
          Our historical timeline is maintained directly by restaurant management to
          preserve verified milestones from 2001 to today.
        </p>
        <a class="button button-light" href="https://elzaguangranada.com/#reservations">Reserve a Table <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </div>

      <div class="story-milestones">
        <?php foreach ($timelineEvents as $ev): ?>
          <div class="story-milestone-row">
            <span><?= Html::e((string) $ev['year_label']) ?></span>
            <div>
              <strong><?= Html::e((string) $ev['title']) ?></strong>
              <p><?= Html::e((string) $ev['description']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
