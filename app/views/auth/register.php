<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register company · JTAMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/app.css" rel="stylesheet"></head>
<body><div class="login-wrap"><div class="card p-4" style="width:100%;max-width:640px">
<h1 class="h4">Register your company</h1><p class="text-muted small">Create a company account to submit trucking service requests and track your deliveries.</p>
<?php flash_messages(false); ?>
<form method="post" class="row g-3"><?= csrf_field() ?>
<?= f_input('company', 'Company name', $v['company'], 'text', 'required maxlength="150"') ?>
<?= f_input('contact', 'Contact person', $v['contact']) ?>
<?= f_input('email', 'Email', $v['email'], 'email', 'required') ?>
<?= f_input('phone', 'Phone', $v['phone']) ?>
<?= f_input('address', 'Address', $v['address'], 'text', '', 'col-12') ?>
<hr class="my-1">
<?= f_input('full_name', 'Your full name', $v['full_name'], 'text', 'required') ?>
<?= f_input('username', 'Username', $v['username'], 'text', 'required pattern="[A-Za-z0-9_.\-]{3,30}" autocomplete="username"') ?>
<?= f_input('password', 'Password (min 8)', '', 'password', 'required minlength="8" autocomplete="new-password"') ?>
<?= f_input('password2', 'Confirm password', '', 'password', 'required minlength="8" autocomplete="new-password"') ?>
<div class="col-12 d-flex gap-2"><button class="btn btn-primary">Create account</button><a class="btn btn-link" href="<?= url('login') ?>">Back to sign in</a></div>
</form></div></div>
<script src="assets/app.js"></script></body></html>
