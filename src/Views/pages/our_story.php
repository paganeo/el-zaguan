<?php

declare(strict_types=1);

use App\Data\PressData;
use App\Support\Html;

/**
 * @var array<int, array<string, mixed>> $timelineEvents
 * @var array<string, string> $siteConfig
 */
$currentPath = '/our-story';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$pressMentions = PressData::mentions();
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
          Restaurante El Zaguán holds a registered trademark in Nicaragua protecting the
          exclusivity of its logo, and is currently in the process of obtaining the
          <strong>SICCS</strong> quality and sustainability certification from
          <strong>SITCA</strong> and <strong>CATA Centroamérica</strong>.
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
          Verified milestones from our 2001 founding beside Granada Cathedral through
          international press features, trademark protection, and ongoing regional certification.
        </p>
        <a class="button button-light" href="#ez-reserve-modal" data-open-reserve>Reserve a Table <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      </div>

      <div class="story-milestones">
        <?php foreach ($timelineEvents as $ev): ?>
          <div class="story-milestone-row">
            <span><?= Html::e((string) $ev['year_label']) ?></span>
            <div>
              <strong><?= Html::e((string) $ev['title']) ?></strong>
              <p><?= Html::e((string) $ev['description']) ?></p>
              <?php if (!empty($ev['source_url']) && !empty($ev['source_label'])): ?>
                <a class="line-link" style="margin-top: 10px;" href="<?= Html::safeHref((string) $ev['source_url']) ?>" target="_blank" rel="noopener noreferrer">
                  <?= Html::e((string) $ev['source_label']) ?> <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i>
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="editorial-section editorial-section--deep" id="press">
    <div class="menu-category-header" style="margin-bottom: 24px;">
      <h2>In the Press &amp; International Guides</h2>
      <p>Verified features and travel guides mentioning Restaurante El Zaguán</p>
    </div>

    <?php foreach ($pressMentions as $press): ?>
      <article class="menu-item-row">
        <div>
          <div class="menu-item-title">
            <h3>
              <a href="<?= Html::safeHref($press['url']) ?>" target="_blank" rel="noopener noreferrer">
                <?= Html::e($press['publication']) ?> — <?= Html::e($press['title']) ?>
              </a>
            </h3>
            <span class="tag-featured"><?= Html::e($press['year']) ?> · <?= Html::e($press['region']) ?></span>
          </div>
          <p><?= Html::e($press['summary']) ?></p>
        </div>
        <span class="menu-item-price" style="font-size: 14px; font-family: var(--font-sans);">
          <a class="line-link" href="<?= Html::safeHref($press['url']) ?>" target="_blank" rel="noopener noreferrer">
            Read <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i>
          </a>
        </span>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
