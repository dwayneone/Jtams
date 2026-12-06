<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in · JTAMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/app.css" rel="stylesheet"></head>
<body><div class="login-wrap"><div class="card p-4" style="width:100%;max-width:400px">
<div class="text-center mb-3"><i class="bi bi-truck-flatbed text-primary" style="font-size:2.5rem"></i>
<h1 class="h4 mt-2 mb-0">JTAMS</h1><div class="text-muted small">Jamaica Trucking Administrative Management System</div></div>
<?php flash_messages(false); ?>
<form method="post"><?= csrf_field() ?>
  <div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" required autofocus autocomplete="username"><div class="invalid-feedback">Enter your username.</div></div>
  <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" required autocomplete="current-password"><div class="invalid-feedback">Enter your password.</div></div>
  <button class="btn btn-primary w-100">Sign in</button>
</form>
<hr><div class="text-center small">Company client? <a href="<?= url('register') ?>">Register your company</a></div>
<div class="text-muted small mt-3"><strong>Demo logins</strong><br>admin / Admin@123 · dispatcher / Dispatch@123<br>hr / Hr@123456 · company / Company@123</div>
</div></div>
<script src="assets/app.js"></script></body></html>
