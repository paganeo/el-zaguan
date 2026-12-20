<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var array<int, array<string, mixed>> $grillItems
 * @var array<string, string> $siteConfig
 */
$currentPath = '/steaks-and-grill';
$isHeroPage = false;
require dirname(__DIR__) . '/partials/header.php';
$whatsappUrl = Html::whatsappOrderUrl();
?>
<main>
  <section class="page-hero">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="https://elzaguangranada.com/">Home</a><span>/</span><span>Steaks &amp; The Grill</span>
    </nav>
    <p class="eyebrow">Culinary Specialization · Granada, Nicaragua</p>
    <h1>Steaks &amp; The Art of the Grill</h1>
    <p class="page-hero-lead">
      Since 2001, grilled meats have anchored Restaurante El Zaguán’s kitchen on Av. la Sirena in Granada, Nicaragua—bringing
      classic cuts, churrasco, and shared parrillada platters to the table.
    </p>
  </section>

  <section class="editorial-section" aria-label="Grill Questions">
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 28px; margin-bottom: 44px; padding-bottom: 36px; border-bottom: 1px solid var(--line);">
      <div>
        <h2 style="font-size: 22px; margin-bottom: 8px;">Where can I try Nicaraguan churrasco in Granada?</h2>
        <p style="font-size: 14px; line-height: 1.65; color: #4A453E; margin: 0;">
          You can try classic 8 oz <a class="inline-link" href="https://elzaguangranada.com/menu/churrasco/">Churrasco</a> at Restaurante El Zaguán on Av. la Sirena, east side of Granada Cathedral in Granada, Nicaragua. Our kitchen grills hand-cut beef over open heat for dine-in, takeaway, or local WhatsApp delivery.
        </p>
      </div>
      <div>
        <h2 style="font-size: 22px; margin-bottom: 8px;">What is Churrasco Maya?</h2>
        <p style="font-size: 14px; line-height: 1.65; color: #4A453E; margin: 0;">
          <a class="inline-link" href="<?= Html::e(Html::url('/menu/churrasco-maya')) ?>">Churrasco Maya 8 oz</a> pairs an 8 oz char-grilled beef churrasco cut with creole sausage, fried cheese, rice and beans, and caramelized sweet plantains.
        </p>
      </div>
      <div>
        <h2 style="font-size: 22px; margin-bottom: 8px;">What can we order to share?</h2>
        <p style="font-size: 14px; line-height: 1.65; color: #4A453E; margin: 0;">
          For sharing across the table, guests can order our <a class="inline-link" href="<?= Html::e(Html::url('/menu/parrillada')) ?>">Parrillada</a> mixed-grill platter or <a class="inline-link" href="<?= Html::e(Html::url('/menu/chorizo-el-zaguan')) ?>">Chorizo El Zaguán (8oz &amp; 16oz)</a>.
        </p>
      </div>
    </div>

    <div class="food-magazine-grid">
      <figure class="food-feature-card">
        <div class="food-img-wrap">
          <video class="ez-loop-video" autoplay muted loop playsinline preload="metadata"
                 poster="<?= Html::e(Html::asset('/assets/media/corte-res-romero.jpg')) ?>"
                 aria-label="Slicing a freshly grilled steak at the table at Restaurante El Zaguán">
            <source src="<?= Html::e(Html::asset('/assets/media/videos/filete-en-mesa.webm')) ?>" type="video/webm">
          </video>
        </div>
        <figcaption class="food-caption">
          <span class="food-caption-cat">Signature Steakhouse</span>
          <h3><a href="<?= Html::e(Html::url('/menu/churrasco')) ?>">Churrasco &amp; Grilled Cuts <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a></h3>
          <p>Hand-cut steaks seared over charcoal with grilled potato and ripe plantains.</p>
        </figcaption>
      </figure>

      <div style="display:flex; flex-direction:column; justify-content:center; gap:20px;">
        <p class="kicker">Our Grill Philosophy</p>
        <h2 style="font-size: clamp(34px, 3.6vw, 48px); line-height: 1.05;">Focused on cut, timing, and table hospitality.</h2>
        <p style="font-family: var(--font-display); font-size: 20px; color: #3E3A34; margin:0;">
          At El Zaguán, the grill is designed around classic cuts that let the meat speak
          for itself—whether you choose a tender Filete Mignon, a traditional Churrasco,
          or a generous Parrillada shared across the table.
        </p>
        <p style="font-size: 14px; color: var(--muted); margin:0;">
          We pair our steaks with house-made sauces, jalapeño or peppercorn finishes, and
          Nicaraguan sides for a balanced dining experience in Granada.
        </p>
        <div class="hero-actions" style="margin-top: 12px;">
          <a class="button button-dark" href="#ez-reserve-modal" data-open-reserve>Reserve a Table <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i></a>
          <a class="button button-copper" href="<?= Html::safeHref($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Order via WhatsApp <i data-lucide="arrow-up-right" class="icon" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
  </section>

  <section class="editorial-section editorial-section--deep">
    <div class="menu-category-header">
      <h2>Steaks &amp; Grilled Selections</h2>
      <p>Select any cut for full description and preparation details</p>
    </div>
    <?php foreach ($grillItems as $item): ?>
      <article class="menu-item-row">
        <div>
          <div class="menu-item-title">
            <h3><a href="<?= Html::e(Html::url('/menu/' . (string) $item['slug'])) ?>"><?= Html::e((string) $item['name']) ?></a></h3>
            <?php if ((string) ($item['portion_label'] ?? '') !== ''): ?>
              <span class="tag-portion"><?= Html::e((string) $item['portion_label']) ?></span>
            <?php endif; ?>
            <?= Html::renderDietaryIcons((string) ($item['dietary_tags'] ?? '')) ?>
            <?php if ((int) $item['is_featured'] === 1): ?>
              <span class="tag-featured">House Specialty</span>
            <?php endif; ?>
          </div>
          <?php if ((string) $item['description'] !== ''): ?>
            <p><?= Html::e((string) $item['description']) ?></p>
          <?php endif; ?>
        </div>
        <div class="menu-item-price">
          <?= Html::renderDualPrice((string) $item['price_usd'], (string) ($item['price_usd_alt'] ?? ''), (string) ($item['portion_label'] ?? '')) ?>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
