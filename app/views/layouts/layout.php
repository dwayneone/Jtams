<?php
declare(strict_types=1);

/** Shared page chrome (sidebar, mobile navbar, title, flash messages). Used by every signed-in view. */

function layout_start(string $title, ?string $active = null): void
{
    $u = user();
    $active ??= get('page', 'dashboard');
    ?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · JTAMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/app.css" rel="stylesheet"></head>
<body>
<?php if ($u): ?>
<nav class="navbar navbar-dark bg-dark d-lg-none px-3">
  <span class="navbar-brand"><i class="bi bi-truck"></i> JTAMS</span>
  <button class="navbar-toggler" data-bs-toggle="offcanvas" data-bs-target="#side" aria-label="Open menu"><span class="navbar-toggler-icon"></span></button>
</nav>
<div class="layout">
<aside class="sidebar offcanvas-lg offcanvas-start bg-dark text-white" id="side">
  <div class="p-3 border-bottom border-secondary">
    <div class="fs-5 fw-bold"><i class="bi bi-truck-flatbed text-warning"></i> JTAMS</div>
    <div class="small text-white-50">Jamaica Trucking Admin Mgmt System</div>
  </div>
  <div class="nav flex-column py-2">
  <?php $grp = null; foreach (nav_items() as [$p, $label, $icon, $roles, $group]):
      if (!in_array($u['role'], $roles, true)) continue;
      if ($group !== $grp && $group !== '') { $grp = $group; echo '<div class="nav-group">' . e($group) . '</div>'; } ?>
    <a class="nav-link <?= $active === $p ? 'active' : '' ?>" href="<?= url($p) ?>"><i class="bi bi-<?= $icon ?>"></i> <?= e($label) ?></a>
  <?php endforeach; ?>
  </div>
  <div class="mt-auto p-3 border-top border-secondary small">
    <div class="fw-semibold"><?= e($u['full_name']) ?></div>
    <div class="text-white-50 mb-2"><?= e(ROLES[$u['role']]) ?></div>
    <a class="btn btn-sm btn-outline-light" href="<?= url('account') ?>">Account</a>
    <form method="post" action="<?= url('logout') ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-warning">Sign out</button></form>
  </div>
</aside>
<main class="content">
<?php endif; ?>
<div class="container-fluid py-3 px-3 px-lg-4">
<h1 class="h3 mb-3"><?= e($title) ?></h1>
<?php flash_messages();
}

function layout_end(): void
{
    ?></div>
<?php if (user()): ?></main></div><?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
</body></html><?php
}
