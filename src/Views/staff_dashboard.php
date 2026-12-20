<?php

declare(strict_types=1);

use App\Models\Inquiry;
use App\Models\Reservation;
use App\Support\Html;

/**
 * @var bool $isReadOnly
 * @var string $staffName
 * @var string $csrfToken
 * @var array<int, array<string, mixed>> $reservations
 * @var array<int, array<string, mixed>> $inquiries
 * @var array<int, array<string, mixed>> $menuCategories
 * @var array<int, array<string, mixed>> $timelineEvents
 * @var array<string, string> $siteConfig
 * @var string|null $statusFilter
 * @var string|null $flashMessage
 */
$isReadOnly = $isReadOnly ?? true;

$statusLabels = [
    'pending' => 'Pendiente',
    'confirmed' => 'Confirmada',
    'seated' => 'En mesa',
    'completed' => 'Completada',
    'cancelled' => 'Cancelada',
    'no_show' => 'No se presentó',
    'new' => 'Nueva',
    'reviewed' => 'Revisada',
    'replied' => 'Respondida',
    'archived' => 'Archivada',
];
$translateStatus = static fn (string $st): string => $statusLabels[$st] ?? ucfirst(str_replace('_', ' ', $st));

$inquiryTypeLabels = [
    'private_events' => 'Evento privado',
    'catering' => 'Catering',
    'contact' => 'Contacto',
    'general' => 'General',
];
$translateInquiryType = static fn (string $t): string => $inquiryTypeLabels[$t] ?? ucwords(str_replace('_', ' ', $t));
?>
<main class="staff-shell">
  <header class="staff-topbar">
    <a class="brand" href="<?= Html::e(Html::url('/')) ?>" aria-label="Restaurante El Zaguán">
      <img class="brand-logo staff-brand-logo" src="<?= Html::e(Html::asset('/assets/brand/el-zaguan-logo-horizontal-dark.svg')) ?>" alt="El Zaguán — De las brasas al plato" width="215" height="55">
    </a>
    <div class="staff-user-actions">
      <?php if ($isReadOnly): ?>
        <span class="staff-greeting">Acceso solo a reservaciones</span>
        <a class="button button-copper button-sm" href="<?= Html::e(Html::url('/staff/login')) ?>">Iniciar sesión para editar menú</a>
      <?php else: ?>
        <span class="staff-greeting">Sesión iniciada como <strong><?= Html::e($staffName) ?></strong></span>
        <form method="post" action="/staff/logout">
          <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
          <button type="submit" class="button button-dark button-sm">Cerrar sesión</button>
        </form>
      <?php endif; ?>
    </div>
  </header>

  <?php if (!$isReadOnly): ?>
    <?php
    $totalMenuCount = 0;
    foreach ($menuCategories as $mc) {
        $totalMenuCount += count($mc['items']);
    }
    ?>
    <nav class="staff-quick-nav" aria-label="Secciones del panel">
      <a class="staff-quick-link" href="#res-heading">Reservaciones (<?= count($reservations) ?>)</a>
      <a class="staff-quick-link" href="#inq-heading">Consultas (<?= count($inquiries) ?>)</a>
      <a class="staff-quick-link staff-quick-link--accent" href="#menu-admin-heading">Menú y Precios (<?= $totalMenuCount ?>)</a>
      <a class="staff-quick-link" href="#timeline-admin-heading">Línea de Tiempo</a>
    </nav>
  <?php endif; ?>

  <?php if (!empty($flashMessage)): ?>
    <div class="alert alert-success" role="status"><?= Html::e($flashMessage) ?></div>
  <?php endif; ?>

  <?php if ($isReadOnly): ?>
    <div class="alert alert-info" role="status">Acceso temporal de reservaciones: puedes ver y actualizar las reservaciones abajo. Inicia sesión para ver consultas o editar el menú y la línea de tiempo.</div>
  <?php endif; ?>

  <!-- Reservaciones -->
  <section aria-labelledby="res-heading">
    <div class="staff-dash-head">
      <div>
        <p class="kicker">Gestión de Reservaciones</p>
        <h1 id="res-heading">Solicitudes de Mesa</h1>
      </div>
      <div class="staff-filters" aria-label="Filtrar reservaciones por estado">
        <a class="filter-pill<?= $statusFilter === null ? ' is-active' : '' ?>" href="/staff">Todas</a>
        <?php foreach (Reservation::VALID_STATUSES as $st): ?>
          <a class="filter-pill<?= $statusFilter === $st ? ' is-active' : '' ?>" href="/staff?status=<?= Html::e($st) ?>">
            <?= Html::e($translateStatus($st)) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($reservations === []): ?>
      <div class="alert alert-info">No hay reservaciones que coincidan con este filtro.</div>
    <?php else: ?>
      <div class="staff-table-wrap">
        <table class="staff-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Cliente</th>
              <th>Contacto</th>
              <th>Fecha y Hora</th>
              <th>Personas</th>
              <th>Notas</th>
              <th>Estado y Nota Interna</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($reservations as $res): ?>
              <tr>
                <td>#<?= (int) $res['id'] ?></td>
                <td><strong><?= Html::e((string) $res['guest_name']) ?></strong></td>
                <td>
                  <?php
                  $resEmail = trim((string) ($res['contact_email'] ?? ''));
                  $resPhone = trim((string) ($res['contact_phone'] ?? ''));
                  ?>
                  <?php if ($resEmail !== '' || $resPhone !== ''): ?>
                    <?php if ($resEmail !== ''): ?><?= Html::e($resEmail) ?><br><?php endif; ?>
                    <?php if ($resPhone !== ''): ?><?= Html::e($resPhone) ?><?php endif; ?>
                  <?php else: ?>
                    <?= Html::e((string) $res['contact_value']) ?>
                  <?php endif; ?>
                </td>
                <td><strong><?= Html::e((string) $res['requested_date']) ?></strong><br><?= Html::e((string) $res['requested_time']) ?></td>
                <td><?= (int) $res['party_size'] ?></td>
                <td><?= $res['notes'] !== null ? Html::e((string) $res['notes']) : '—' ?></td>
                <td>
                  <form method="post" action="/staff/reservations/status" class="status-form">
                    <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
                    <input type="hidden" name="reservation_id" value="<?= (int) $res['id'] ?>">
                    <input type="hidden" name="return_filter" value="<?= Html::e((string) ($statusFilter ?? '')) ?>">
                    <select name="status" aria-label="Estado para la reservación #<?= (int) $res['id'] ?>">
                      <?php foreach (Reservation::VALID_STATUSES as $st): ?>
                        <option value="<?= Html::e($st) ?>"<?= $res['status'] === $st ? ' selected' : '' ?>><?= Html::e($translateStatus($st)) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <input type="text" name="staff_note" maxlength="500" placeholder="Nota interna" value="<?= Html::e((string) ($res['staff_note'] ?? '')) ?>">
                    <button type="submit" class="button button-copper button-sm">Guardar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <?php if (!$isReadOnly): ?>
  <!-- Consultas de Eventos, Catering y Contacto -->
  <section aria-labelledby="inq-heading">
    <div class="staff-dash-head">
      <div>
        <p class="kicker">Eventos, Catering y Mensajes</p>
        <h2 id="inq-heading">Consultas de Clientes</h2>
      </div>
    </div>
    <?php if ($inquiries === []): ?>
      <div class="alert alert-info">Aún no se han recibido consultas.</div>
    <?php else: ?>
      <div class="staff-table-wrap">
        <table class="staff-table">
          <thead>
            <tr>
              <th>Tipo</th>
              <th>Nombre y Contacto</th>
              <th>Fecha / Invitados</th>
              <th>Mensaje</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($inquiries as $inq): ?>
              <tr>
                <td><strong><?= Html::e($translateInquiryType((string) $inq['inquiry_type'])) ?></strong></td>
                <td><strong><?= Html::e((string) $inq['full_name']) ?></strong><br><?= Html::e((string) $inq['contact_value']) ?></td>
                <td><?= $inq['event_date'] ? Html::e((string) $inq['event_date']) : '—' ?> / <?= $inq['guest_count'] ? (int) $inq['guest_count'] . ' invitados' : '—' ?></td>
                <td><?= Html::e((string) $inq['message']) ?></td>
                <td>
                  <form method="post" action="/staff/inquiries/status" class="status-form">
                    <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
                    <input type="hidden" name="inquiry_id" value="<?= (int) $inq['id'] ?>">
                    <select name="status">
                      <?php foreach (Inquiry::VALID_STATUSES as $st): ?>
                        <option value="<?= Html::e($st) ?>"<?= $inq['status'] === $st ? ' selected' : '' ?>><?= Html::e($translateStatus($st)) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="button button-copper button-sm">Guardar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- Administración de Menú y Bebidas -->
  <section aria-labelledby="menu-admin-heading">
    <div class="staff-dash-head">
      <div>
        <p class="kicker">Catálogo de Base de Datos · Tipo de cambio oficial C$ 36.6243</p>
        <h2 id="menu-admin-heading">Menú y Bebidas (Agregar, Editar y Eliminar)</h2>
      </div>
      <input type="search" id="staff-menu-search" class="staff-menu-search" placeholder="Buscar platillo o bebida..." aria-label="Buscar platillo o bebida">
    </div>

    <!-- Formulario para agregar nuevo platillo o bebida -->
    <div class="staff-card staff-add-item-card">
      <h3>Agregar nuevo platillo o bebida</h3>
      <form method="post" action="/staff/menu/create" class="staff-create-grid">
        <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">

        <div class="staff-field">
          <label for="new_category_id">Categoría *</label>
          <select id="new_category_id" name="category_id" required>
            <optgroup label="Comida y Postres">
              <?php foreach ($menuCategories as $cat): ?>
                <?php if (($cat['section_group'] ?? 'food') === 'food'): ?>
                  <option value="<?= (int) $cat['id'] ?>"><?= Html::e((string) $cat['name']) ?></option>
                <?php endif; ?>
              <?php endforeach; ?>
            </optgroup>
            <optgroup label="Bebidas y Bar">
              <?php foreach ($menuCategories as $cat): ?>
                <?php if (($cat['section_group'] ?? 'food') === 'beverage'): ?>
                  <option value="<?= (int) $cat['id'] ?>"><?= Html::e((string) $cat['name']) ?></option>
                <?php endif; ?>
              <?php endforeach; ?>
            </optgroup>
          </select>
        </div>

        <div class="staff-field">
          <label for="new_name">Nombre (en español) *</label>
          <input type="text" id="new_name" name="name" maxlength="160" required placeholder="Ej. Filete a la Plancha">
        </div>

        <div class="staff-field">
          <label for="new_price_usd">Precio US$ *</label>
          <input type="text" id="new_price_usd" name="price_usd" required placeholder="12.50" pattern="\d+(\.\d{1,2})?">
        </div>

        <div class="staff-field">
          <label for="new_price_usd_alt">Segundo precio US$ (opcional)</label>
          <input type="text" id="new_price_usd_alt" name="price_usd_alt" placeholder="Para rango o jarra" pattern="(\d+(\.\d{1,2})?)?">
        </div>

        <div class="staff-field">
          <label for="new_portion">Porción / etiqueta (opcional)</label>
          <input type="text" id="new_portion" name="portion_label" maxlength="120" placeholder="Ej. 8oz, 12oz, Glass / Jug">
        </div>

        <div class="staff-field">
          <label for="new_brand_logo">Logo de marca (opcional)</label>
          <select id="new_brand_logo" name="brand_logo">
            <option value="">Ninguno</option>
            <option value="flor-de-cana">Flor de Caña (Rum)</option>
            <option value="flor-de-cana-seltzer">Flor de Caña Premium Seltzer</option>
          </select>
        </div>

        <div class="staff-field staff-field--wide">
          <label for="new_description">Descripción (en inglés para la web)</label>
          <input type="text" id="new_description" name="description" maxlength="500" placeholder="Descripción corta que verán los comensales">
        </div>

        <div class="staff-field staff-field--wide">
          <label for="new_elaboration">Preparación / cómo se sirve</label>
          <input type="text" id="new_elaboration" name="elaboration" maxlength="1000" placeholder="Detalle para la página individual del platillo o bebida">
        </div>

        <div class="staff-field staff-field--full staff-checks-row">
          <span class="staff-checks-label">Iconos dietéticos:</span>
          <label><input type="checkbox" name="dietary_tags[]" value="without_wheat"> Sin trigo (Without Wheat)</label>
          <label><input type="checkbox" name="dietary_tags[]" value="dairy_free"> Sin lácteos (Dairy-Free)</label>
          <label><input type="checkbox" name="dietary_tags[]" value="vegetarian"> Vegetariano (Vegetarian)</label>
          <label><input type="checkbox" name="dietary_tags[]" value="vegan"> Vegano (Vegan)</label>
        </div>

        <div class="staff-field staff-field--full staff-checks-row">
          <label><input type="checkbox" name="is_available" value="1" checked> Disponible</label>
          <label><input type="checkbox" name="is_featured" value="1"> Destacado</label>
          <button type="submit" class="button button-copper button-sm" style="margin-left:auto;">+ Agregar al menú</button>
        </div>
      </form>
    </div>

    <div class="staff-table-wrap">
      <table class="staff-table">
        <thead>
          <tr>
            <th>Categoría</th>
            <th>Platillo / Bebida</th>
            <th>Editar precio (US$), porción, descripción y estado</th>
          </tr>
        </thead>
        <tbody id="staff-menu-tbody">
          <?php foreach ($menuCategories as $cat): ?>
            <?php foreach ($cat['items'] as $item): ?>
              <tr data-search="<?= Html::e(mb_strtolower((string) $cat['name'] . ' ' . (string) $item['name'])) ?>">
                <td>
                  <?= Html::e((string) $cat['name']) ?>
                  <br><small style="color:var(--muted);"><?= ($cat['section_group'] ?? 'food') === 'beverage' ? 'Bebida' : 'Comida' ?></small>
                </td>
                <td>
                  <strong><?= Html::e((string) $item['name']) ?></strong>
                  <?php if (($nio = Html::toCordobas((string) $item['price_usd'])) !== null): ?>
                    <br><small style="color:var(--muted);">C$ <?= Html::e($nio) ?></small>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="staff-row-actions">
                    <form method="post" action="/staff/menu/update" class="status-form">
                      <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
                      <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
                      <input type="text" name="price_usd" value="<?= Html::e((string) $item['price_usd']) ?>" placeholder="US$" title="Precio principal en US$" style="width:76px;">
                      <input type="text" name="price_usd_alt" value="<?= Html::e((string) ($item['price_usd_alt'] ?? '')) ?>" placeholder="US$ 2" title="Segundo precio (rango o jarra)" style="width:68px;">
                      <input type="text" name="portion_label" value="<?= Html::e((string) ($item['portion_label'] ?? '')) ?>" placeholder="Porción" title="Etiqueta de porción" style="width:90px;">
                      <input type="text" name="description" value="<?= Html::e((string) $item['description']) ?>" placeholder="Descripción" style="width:190px;">
                      <input type="text" name="elaboration" value="<?= Html::e((string) ($item['elaboration'] ?? '')) ?>" placeholder="Preparación" style="width:200px;">
                      <label style="font-size:12px;"><input type="checkbox" name="is_available" value="1"<?= (int) $item['is_available'] === 1 ? ' checked' : '' ?>> Disponible</label>
                      <label style="font-size:12px;"><input type="checkbox" name="is_featured" value="1"<?= (int) $item['is_featured'] === 1 ? ' checked' : '' ?>> Destacado</label>
                      <button type="submit" class="button button-dark button-sm">Guardar</button>
                    </form>
                    <form method="post" action="/staff/menu/delete" onsubmit="return confirm('¿Seguro que deseas eliminar «<?= Html::e((string) $item['name']) ?>» del menú?');">
                      <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
                      <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
                      <button type="submit" class="button button-danger button-sm">Eliminar</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Línea de Tiempo Histórica -->
  <section aria-labelledby="timeline-admin-heading">
    <div class="staff-dash-head">
      <div>
        <p class="kicker">Nuestra Historia</p>
        <h2 id="timeline-admin-heading">Línea de Tiempo Histórica</h2>
      </div>
    </div>
    <div class="staff-table-wrap">
      <table class="staff-table">
        <thead>
          <tr>
            <th>Año</th>
            <th>Título y Descripción</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($timelineEvents as $ev): ?>
            <tr>
              <td><?= Html::e((string) $ev['year_label']) ?></td>
              <td>
                <form method="post" action="/staff/timeline/save" class="status-form">
                  <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
                  <input type="hidden" name="event_id" value="<?= (int) $ev['id'] ?>">
                  <input type="hidden" name="sort_order" value="<?= (int) $ev['sort_order'] ?>">
                  <input type="text" name="year_label" value="<?= Html::e((string) $ev['year_label']) ?>" style="width:110px;">
                  <input type="text" name="title" value="<?= Html::e((string) $ev['title']) ?>" style="width:210px;">
                  <input type="text" name="description" value="<?= Html::e((string) $ev['description']) ?>" style="width:320px;">
                  <button type="submit" class="button button-dark button-sm">Guardar</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
  <?php endif; ?>
</main>
