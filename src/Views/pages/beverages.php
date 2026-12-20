<?php

declare(strict_types=1);

use App\Models\Menu;
use App\Support\Html;

/**
 * @var array<int, array<string, mixed>> $beverageCategories
 * @var array<string, string> $siteConfig
 */
$currentPath = '/beverages';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$whatsappUrl = Html::whatsappOrderUrl();

$bySlug = [];
foreach ($beverageCategories as $cat) {
    $bySlug[(string) $cat['slug']] = $cat;
}

$renderDrinkList = static function (array $cat): void {
    foreach ($cat['items'] as $item):
        $isSeltzerHighlight = ($item['slug'] ?? '') === 'flor-de-cana-premium-seltzer';
        if ($isSeltzerHighlight):
            continue;
        endif;
        ?>
        <article class="bev-item-row">
          <div class="bev-item-info">
            <span class="bev-item-name">
              <a href="<?= Html::e(Html::url('/menu/' . (string) $item['slug'])) ?>"><?= Html::e((string) $item['name']) ?></a>
              <?php if ((string) ($item['portion_label'] ?? '') !== '' && !in_array((string) $cat['slug'], ['white-wines', 'red-wines'], true)): ?>
                <span class="tag-portion"><?= Html::e((string) $item['portion_label']) ?></span>
              <?php endif; ?>
            </span>
            <?php if ((string) $item['description'] !== '' && in_array((string) $cat['slug'], ['cocktails', 'white-wines', 'red-wines'], true)): ?>
              <span class="bev-item-desc"><?= Html::e((string) $item['description']) ?></span>
            <?php endif; ?>
          </div>
          <div class="bev-item-price">
            <?= Html::renderDualPrice((string) $item['price_usd'], (string) ($item['price_usd_alt'] ?? ''), (string) ($item['portion_label'] ?? '')) ?>
          </div>
        </article>
        <?php
    endforeach;
};
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="<?= Html::e(Html::url('/')) ?>">Home</a><span>/</span>
      <a href="<?= Html::e(Html::url('/menu')) ?>">Our Menu</a><span>/</span>
      <span>Beverages &amp; Bar</span>
    </nav>
    <p class="eyebrow">Drinks Menu · Last Updated <?= Html::e(Menu::VERIFIED_DATE) ?> · Taxes Not Included</p>
    <h1>Beverages &amp; Bar</h1>
    <p class="page-hero-lead">
      Natural fruit refreshments, freshly brewed coffee, national and imported beers, Flor de Caña rums and premium seltzers, wines, cocktails, and digestifs. Primary prices in US dollars with the official córdoba equivalent underneath (BCN rate: <strong>36.6243</strong>).
    </p>
    <div class="hero-actions" style="margin-top: 24px;">
      <a class="button button-outline" href="<?= Html::e(Html::url('/menu')) ?>">← Back to Food Menu</a>
      <a class="button button-copper" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
    </div>
  </section>

  <section class="editorial-section">
    <div class="menu-tabs" role="tablist" aria-label="Beverage sections">
      <a class="menu-tab is-active" href="#bev-refreshments">Beverages &amp; Coffee</a>
      <a class="menu-tab" href="#bev-beers">Beers &amp; Seltzers</a>
      <a class="menu-tab" href="#bev-flor-de-cana">Flor de Caña &amp; Shots</a>
      <a class="menu-tab" href="#bev-wines">Wines</a>
      <a class="menu-tab" href="#bev-cocktails">Cocktails &amp; Digestifs</a>
    </div>

    <!-- SECTION 1: Soft Drinks, Coffee, Beers & Seltzers / Flor de Caña & Shots -->
    <div class="bev-sheet-grid" id="bev-refreshments">
      <div class="bev-column">
        <?php if (isset($bySlug['beverages'])): ?>
          <section class="bev-block" id="cat-beverages">
            <h2><?= Html::e((string) $bySlug['beverages']['name']) ?></h2>
            <figure class="bev-feature-photo">
              <img src="<?= Html::e(Html::asset('/assets/media/refresco-natural-pitahaya.jpg')) ?>"
                   alt="Fresh natural pitahaya drink at Restaurante El Zaguán"
                   loading="lazy" width="1080" height="1350">
              <figcaption>Refrescos Naturales · Fresh seasonal fruit drinks</figcaption>
            </figure>
            <?php $renderDrinkList($bySlug['beverages']); ?>
          </section>
        <?php endif; ?>

        <?php if (isset($bySlug['coffee'])): ?>
          <section class="bev-block" id="cat-coffee">
            <h2><?= Html::e((string) $bySlug['coffee']['name']) ?></h2>
            <figure class="bev-feature-photo">
              <video class="ez-loop-video ez-loop-video--coffee" autoplay muted loop playsinline preload="metadata"
                     poster="<?= Html::e(Html::asset('/assets/media/cafe-latte.jpg')) ?>"
                     aria-label="Espresso bar at Restaurante El Zaguán">
                <source src="<?= Html::e(Html::asset('/assets/media/videos/cafe-espresso.webm')) ?>" type="video/webm">
              </video>
              <figcaption>Coffee · Espresso &amp; Latte service</figcaption>
            </figure>
            <?php $renderDrinkList($bySlug['coffee']); ?>
          </section>
        <?php endif; ?>

        <div id="bev-beers">
          <?php if (isset($bySlug['national-beer'])): ?>
            <section class="bev-block" id="cat-national-beer">
              <h2><?= Html::e((string) $bySlug['national-beer']['name']) ?></h2>
              <?php $renderDrinkList($bySlug['national-beer']); ?>
            </section>
          <?php endif; ?>

          <?php if (isset($bySlug['foreign-beers'])): ?>
            <section class="bev-block" id="cat-foreign-beers">
              <h2><?= Html::e((string) $bySlug['foreign-beers']['name']) ?></h2>
              <figure class="bev-feature-photo">
                <img src="<?= Html::e(Html::asset('/assets/media/cervezas-extranjeras.jpg')) ?>"
                     alt="Chilled imported beers including Mythos, Heineken, and Smirnoff at Restaurante El Zaguán"
                     loading="lazy" width="843" height="1020">
                <figcaption>Foreign Beers · Served ice-cold</figcaption>
              </figure>
              <?php $renderDrinkList($bySlug['foreign-beers']); ?>
            </section>
          <?php endif; ?>

          <?php if (isset($bySlug['seltzers'])): ?>
            <section class="bev-block" id="cat-seltzers">
              <h2><?= Html::e((string) $bySlug['seltzers']['name']) ?></h2>
              <?php $renderDrinkList($bySlug['seltzers']); ?>
            </section>
          <?php endif; ?>
        </div>
      </div>

      <div class="bev-column" id="bev-flor-de-cana">
        <?php if (isset($bySlug['flor-de-cana-shots'])): ?>
          <section class="bev-block bev-block--fdc" id="cat-flor-de-cana-shots">
            <div class="fdc-brand-header">
              <img class="fdc-logo" src="<?= Html::e(Html::asset('/assets/brand/flor-de-cana-logo.svg')) ?>" alt="Flor de Caña Rum Est. 1890" width="220" height="86">
              <span class="fdc-shots-badge">Shots</span>
            </div>
            <?php $renderDrinkList($bySlug['flor-de-cana-shots']); ?>
          </section>
        <?php endif; ?>

        <?php
        $fdcSeltzer = null;
        if (isset($bySlug['seltzers'])) {
            foreach ($bySlug['seltzers']['items'] as $si) {
                if (($si['slug'] ?? '') === 'flor-de-cana-premium-seltzer') {
                    $fdcSeltzer = $si;
                    break;
                }
            }
        }
        ?>
        <?php if ($fdcSeltzer !== null): ?>
          <section class="bev-block bev-block--seltzer">
            <div class="fdc-seltzer-header">
              <img class="fdc-seltzer-logo" src="<?= Html::e(Html::asset('/assets/brand/flor-de-cana-seltzer-logo.svg')) ?>" alt="Flor de Caña Premium Seltzer" width="270" height="71">
            </div>
            <div class="fdc-seltzer-box">
              <p class="fdc-seltzer-flavors"><?= Html::e((string) $fdcSeltzer['description']) ?></p>
              <div class="bev-item-price">
                <?= Html::renderDualPrice((string) $fdcSeltzer['price_usd']) ?>
              </div>
            </div>
          </section>
        <?php endif; ?>

        <?php if (isset($bySlug['tequila-shots'])): ?>
          <section class="bev-block" id="cat-tequila-shots">
            <h2><?= Html::e((string) $bySlug['tequila-shots']['name']) ?></h2>
            <?php $renderDrinkList($bySlug['tequila-shots']); ?>
          </section>
        <?php endif; ?>

        <?php if (isset($bySlug['vodka-shots'])): ?>
          <section class="bev-block" id="cat-vodka-shots">
            <h2><?= Html::e((string) $bySlug['vodka-shots']['name']) ?></h2>
            <?php $renderDrinkList($bySlug['vodka-shots']); ?>
          </section>
        <?php endif; ?>

        <?php if (isset($bySlug['whisky'])): ?>
          <section class="bev-block" id="cat-whisky">
            <h2><?= Html::e((string) $bySlug['whisky']['name']) ?></h2>
            <?php $renderDrinkList($bySlug['whisky']); ?>
          </section>
        <?php endif; ?>
      </div>
    </div>

    <div class="bev-divider"></div>

    <!-- SECTION 2: Wines / Cocktails & Digestifs -->
    <div class="bev-sheet-grid" id="bev-wines">
      <div class="bev-column">
        <?php if (isset($bySlug['white-wines'])): ?>
          <section class="bev-block" id="cat-white-wines">
            <h2><?= Html::e((string) $bySlug['white-wines']['name']) ?></h2>
            <?php
            $lastGroup = '';
            foreach ($bySlug['white-wines']['items'] as $item):
                $group = (string) ($item['portion_label'] ?? '');
                if ($group !== '' && $group !== $lastGroup):
                    $lastGroup = $group;
                    echo '<h3 class="bev-subgroup-title">' . Html::e($group) . '</h3>';
                endif;
                ?>
                <article class="bev-item-row">
                  <div class="bev-item-info">
                    <span class="bev-item-name">
                      <a href="<?= Html::e(Html::url('/menu/' . (string) $item['slug'])) ?>"><?= Html::e((string) $item['name']) ?></a>
                    </span>
                    <span class="bev-item-desc"><?= Html::e((string) $item['description']) ?></span>
                  </div>
                  <div class="bev-item-price"><?= Html::renderDualPrice((string) $item['price_usd']) ?></div>
                </article>
            <?php endforeach; ?>
          </section>
        <?php endif; ?>

        <?php if (isset($bySlug['red-wines'])): ?>
          <section class="bev-block" id="cat-red-wines">
            <h2><?= Html::e((string) $bySlug['red-wines']['name']) ?></h2>
            <figure class="bev-feature-photo">
              <img src="<?= Html::e(Html::asset('/assets/media/vinos-tintos.jpg')) ?>"
                   alt="Red wine selection at Restaurante El Zaguán"
                   loading="lazy" width="843" height="960">
              <figcaption>Red Wines · Curated bottles from Argentina, Chile &amp; Spain</figcaption>
            </figure>
            <?php
            $lastGroup = '';
            foreach ($bySlug['red-wines']['items'] as $item):
                $group = (string) ($item['portion_label'] ?? '');
                if ($group !== '' && $group !== $lastGroup):
                    $lastGroup = $group;
                    echo '<h3 class="bev-subgroup-title">' . Html::e($group) . '</h3>';
                endif;
                ?>
                <article class="bev-item-row">
                  <div class="bev-item-info">
                    <span class="bev-item-name">
                      <a href="<?= Html::e(Html::url('/menu/' . (string) $item['slug'])) ?>"><?= Html::e((string) $item['name']) ?></a>
                    </span>
                    <span class="bev-item-desc"><?= Html::e((string) $item['description']) ?></span>
                  </div>
                  <div class="bev-item-price"><?= Html::renderDualPrice((string) $item['price_usd']) ?></div>
                </article>
            <?php endforeach; ?>
          </section>
        <?php endif; ?>
      </div>

      <div class="bev-column" id="bev-cocktails">
        <?php if (isset($bySlug['cocktails'])): ?>
          <section class="bev-block" id="cat-cocktails">
            <h2><?= Html::e((string) $bySlug['cocktails']['name']) ?></h2>
            <figure class="bev-feature-photo">
              <img src="<?= Html::e(Html::asset('/assets/media/margarita-maracuya.jpg')) ?>"
                   alt="Margarita Maracuyá with fresh passion fruit at Restaurante El Zaguán"
                   loading="lazy" width="1080" height="1920">
              <figcaption>Margarita Maracuyá · Prepared fresh at our bar</figcaption>
            </figure>
            <?php foreach ($bySlug['cocktails']['items'] as $item): ?>
              <article class="bev-item-row">
                <div class="bev-item-info">
                  <span class="bev-item-name">
                    <a href="<?= Html::e(Html::url('/menu/' . (string) $item['slug'])) ?>"><?= Html::e((string) $item['name']) ?></a>
                    <?php if ((string) ($item['brand_logo'] ?? '') !== ''): ?>
                      <span class="tag-fdc">Flor de Caña</span>
                    <?php endif; ?>
                  </span>
                  <?php if ((string) $item['description'] !== ''): ?>
                    <span class="bev-item-desc"><?= Html::e((string) $item['description']) ?></span>
                  <?php endif; ?>
                </div>
                <div class="bev-item-price"><?= Html::renderDualPrice((string) $item['price_usd']) ?></div>
              </article>
            <?php endforeach; ?>
          </section>
        <?php endif; ?>

        <?php if (isset($bySlug['appetizers-and-digestifs'])): ?>
          <section class="bev-block" id="cat-appetizers-and-digestifs">
            <h2><?= Html::e((string) $bySlug['appetizers-and-digestifs']['name']) ?></h2>
            <?php $renderDrinkList($bySlug['appetizers-and-digestifs']); ?>
          </section>
        <?php endif; ?>
      </div>
    </div>

    <div class="bev-legal-notice" role="note">
      <span class="age-badge">+18</span>
      <span>El consumo excesivo de este producto perjudica la salud. · Taxes not included · Official exchange rate: C$ 36.6243 per US$ 1.</span>
    </div>

    <div class="hero-actions" style="margin-top: 32px;">
      <a class="button button-dark" href="<?= Html::e(Html::url('/menu')) ?>">View Food &amp; Desserts Menu <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
      <a class="button button-copper" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
    </div>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
