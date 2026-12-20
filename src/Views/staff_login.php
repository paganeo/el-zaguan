<?php

declare(strict_types=1);

use App\Support\Html;

/**
 * @var string $csrfToken
 * @var string|null $error
 * @var string|null $notice
 * @var string $usernameOld
 */
?>
<main class="staff-shell">
  <header class="staff-topbar">
    <a class="brand" href="<?= Html::e(Html::url('/')) ?>" aria-label="Restaurante El Zaguán">
      <img class="brand-logo staff-brand-logo" src="<?= Html::e(Html::asset('/assets/brand/el-zaguan-logo-horizontal-dark.svg')) ?>" alt="El Zaguán — De las brasas al plato" width="215" height="55">
    </a>
    <a class="line-link" href="<?= Html::e(Html::url('/')) ?>"><i data-lucide="arrow-left" class="icon" aria-hidden="true"></i> Volver al sitio público</a>
  </header>

  <section class="staff-card staff-login-card" aria-labelledby="staff-login-title">
    <p class="kicker">Área Privada</p>
    <h1 id="staff-login-title">Iniciar Sesión</h1>
    <p class="staff-sub">Acceso exclusivo para personal autorizado del restaurante.</p>

    <?php if (!empty($notice)): ?>
      <div class="alert alert-info" role="status"><?= Html::e($notice) ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-error" role="alert"><?= Html::e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="/staff/login" class="res-form">
      <input type="hidden" name="csrf_token" value="<?= Html::e($csrfToken) ?>">

      <div class="form-row">
        <label for="username">Usuario</label>
        <input type="text" id="username" name="username" required autocomplete="username"
               value="<?= Html::e($usernameOld) ?>">
      </div>

      <div class="form-row">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">
      </div>

      <button type="submit" class="button button-dark form-submit">
        Entrar <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i>
      </button>
    </form>
  </section>
</main>
