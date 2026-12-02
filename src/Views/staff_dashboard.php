<?php

declare(strict_types=1);

use App\Models\Inquiry;
use App\Models\Reservation;
use App\Support\Html;

/**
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
?>
<main class="staff-shell">
  <header class="staff-topbar">
    <a class="brand" href="https://elzaguangranada.com/">
      <span class="brand-mark">Z</span>
      <span class="brand-name">El Zaguán</span>
      <span class="brand-place">Staff Portal</span>
    </a>
    <div class="staff-user-actions">
      <span class="staff-greeting">Signed in as <strong><?= Html::e($staffName) ?></strong></span>
      <form method="post" action="https://elzaguangranada.com/staff/logout">
        <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
        <button type="submit" class="button button-dark button-sm">Sign Out</button>
      </form>
    </div>
  </header>

  <?php if (!empty($flashMessage)): ?>
    <div class="alert alert-success" role="status"><?= Html::e($flashMessage) ?></div>
  <?php endif; ?>

  <!-- Reservations -->
  <section aria-labelledby="res-heading">
    <div class="staff-dash-head">
      <div>
        <p class="kicker">Reservation Management</p>
        <h1 id="res-heading">Guest Table Requests</h1>
      </div>
      <div class="staff-filters" aria-label="Filter reservations by status">
        <a class="filter-pill<?= $statusFilter === null ? ' is-active' : '' ?>" href="https://elzaguangranada.com/staff/">All</a>
        <?php foreach (Reservation::VALID_STATUSES as $st): ?>
          <a class="filter-pill<?= $statusFilter === $st ? ' is-active' : '' ?>" href="https://elzaguangranada.com/staff?status=<?= Html::e($st) ?>">
            <?= Html::e(ucfirst($st)) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($reservations === []): ?>
      <div class="alert alert-info">No reservation requests match this filter.</div>
    <?php else: ?>
      <div class="staff-table-wrap">
        <table class="staff-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Guest</th>
              <th>Contact</th>
              <th>Date &amp; Time</th>
              <th>Party</th>
              <th>Notes</th>
              <th>Status &amp; Staff Note</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($reservations as $res): ?>
              <tr>
                <td>#<?= (int) $res['id'] ?></td>
                <td><strong><?= Html::e((string) $res['guest_name']) ?></strong></td>
                <td><?= Html::e((string) $res['contact_value']) ?></td>
                <td><strong><?= Html::e((string) $res['requested_date']) ?></strong><br><?= Html::e((string) $res['requested_time']) ?></td>
                <td><?= (int) $res['party_size'] ?></td>
                <td><?= $res['notes'] !== null ? Html::e((string) $res['notes']) : '—' ?></td>
                <td>
                  <form method="post" action="https://elzaguangranada.com/staff/reservations/status" class="status-form">
                    <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
                    <input type="hidden" name="reservation_id" value="<?= (int) $res['id'] ?>">
                    <input type="hidden" name="return_filter" value="<?= Html::e((string) ($statusFilter ?? '')) ?>">
                    <select name="status" aria-label="Status for reservation #<?= (int) $res['id'] ?>">
                      <?php foreach (Reservation::VALID_STATUSES as $st): ?>
                        <option value="<?= Html::e($st) ?>"<?= $res['status'] === $st ? ' selected' : '' ?>><?= Html::e(ucfirst($st)) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <input type="text" name="staff_note" maxlength="500" placeholder="Internal note" value="<?= Html::e((string) ($res['staff_note'] ?? '')) ?>">
                    <button type="submit" class="button button-copper button-sm">Save</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- Event, Catering & Contact Inquiries -->
  <section aria-labelledby="inq-heading">
    <div class="staff-dash-head">
      <div>
        <p class="kicker">Events, Catering &amp; Messages</p>
        <h2 id="inq-heading">Customer Inquiries</h2>
      </div>
    </div>
    <?php if ($inquiries === []): ?>
      <div class="alert alert-info">No inquiries submitted yet.</div>
    <?php else: ?>
      <div class="staff-table-wrap">
        <table class="staff-table">
          <thead>
            <tr>
              <th>Type</th>
              <th>Name &amp; Contact</th>
              <th>Event Date / Guests</th>
              <th>Message</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($inquiries as $inq): ?>
              <tr>
                <td><strong><?= Html::e(ucwords(str_replace('_', ' ', (string) $inq['inquiry_type']))) ?></strong></td>
                <td><strong><?= Html::e((string) $inq['full_name']) ?></strong><br><?= Html::e((string) $inq['contact_value']) ?></td>
                <td><?= $inq['event_date'] ? Html::e((string) $inq['event_date']) : '—' ?> / <?= $inq['guest_count'] ? (int) $inq['guest_count'] . ' guests' : '—' ?></td>
                <td><?= Html::e((string) $inq['message']) ?></td>
                <td>
                  <form method="post" action="https://elzaguangranada.com/staff/inquiries/status" class="status-form">
                    <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
                    <input type="hidden" name="inquiry_id" value="<?= (int) $inq['id'] ?>">
                    <select name="status">
                      <?php foreach (Inquiry::VALID_STATUSES as $st): ?>
                        <option value="<?= Html::e($st) ?>"<?= $inq['status'] === $st ? ' selected' : '' ?>><?= Html::e(ucfirst($st)) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="button button-copper button-sm">Save</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- Menu Pricing & Availability Editor -->
  <section aria-labelledby="menu-admin-heading">
    <div class="staff-dash-head">
      <div>
        <p class="kicker">Database Catalog</p>
        <h2 id="menu-admin-heading">Menu Prices &amp; Availability</h2>
      </div>
    </div>
    <div class="staff-table-wrap">
      <table class="staff-table">
        <thead>
          <tr>
            <th>Category</th>
            <th>Dish</th>
            <th>Edit Price (US$), Description &amp; Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($menuCategories as $cat): ?>
            <?php foreach ($cat['items'] as $item): ?>
              <tr>
                <td><?= Html::e((string) $cat['name']) ?></td>
                <td><strong><?= Html::e((string) $item['name']) ?></strong></td>
                <td>
                  <form method="post" action="https://elzaguangranada.com/staff/menu/update" class="status-form">
                    <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
                    <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
                    <input type="text" name="price_usd" value="<?= Html::e((string) $item['price_usd']) ?>" placeholder="15.00" style="width:84px;">
                    <input type="text" name="description" value="<?= Html::e((string) $item['description']) ?>" placeholder="Description" style="width:200px;">
                    <input type="text" name="elaboration" value="<?= Html::e((string) ($item['elaboration'] ?? '')) ?>" placeholder="Preparation / Elaboration" style="width:240px;">
                    <label style="font-size:12px;"><input type="checkbox" name="is_available" value="1"<?= (int) $item['is_available'] === 1 ? ' checked' : '' ?>> Available</label>
                    <label style="font-size:12px;"><input type="checkbox" name="is_featured" value="1"<?= (int) $item['is_featured'] === 1 ? ' checked' : '' ?>> Featured</label>
                    <button type="submit" class="button button-dark button-sm">Update</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Historical Timeline Editor -->
  <section aria-labelledby="timeline-admin-heading">
    <div class="staff-dash-head">
      <div>
        <p class="kicker">Our Story</p>
        <h2 id="timeline-admin-heading">Editable Historical Timeline</h2>
      </div>
    </div>
    <div class="staff-table-wrap">
      <table class="staff-table">
        <thead>
          <tr>
            <th>Year</th>
            <th>Title &amp; Description</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($timelineEvents as $ev): ?>
            <tr>
              <td><?= Html::e((string) $ev['year_label']) ?></td>
              <td>
                <form method="post" action="https://elzaguangranada.com/staff/timeline/save" class="status-form">
                  <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">
                  <input type="hidden" name="event_id" value="<?= (int) $ev['id'] ?>">
                  <input type="hidden" name="sort_order" value="<?= (int) $ev['sort_order'] ?>">
                  <input type="text" name="year_label" value="<?= Html::e((string) $ev['year_label']) ?>" style="width:110px;">
                  <input type="text" name="title" value="<?= Html::e((string) $ev['title']) ?>" style="width:210px;">
                  <input type="text" name="description" value="<?= Html::e((string) $ev['description']) ?>" style="width:320px;">
                  <button type="submit" class="button button-dark button-sm">Save</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
