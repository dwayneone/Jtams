<?php layout_start('My Account'); ?>
<div class="row"><div class="col-lg-5"><div class="card"><div class="card-body">
<dl class="row mb-0">
 <dt class="col-4">Name</dt><dd class="col-8"><?= e($u['full_name']) ?></dd>
 <dt class="col-4">Username</dt><dd class="col-8"><?= e($u['username']) ?></dd>
 <dt class="col-4">Role</dt><dd class="col-8"><?= e(ROLES[$u['role']]) ?></dd>
 <dt class="col-4">Email</dt><dd class="col-8"><?= e($u['email']) ?></dd>
</dl></div></div></div>
<div class="col-lg-5 mt-3 mt-lg-0"><div class="card"><div class="card-body">
<h2 class="h5">Change password</h2>
<form method="post" class="row g-3"><?= csrf_field() ?>
<?= f_input('current_password', 'Current password', '', 'password', 'required autocomplete="current-password"', 'col-12') ?>
<?= f_input('new_password', 'New password', '', 'password', 'required minlength="8" autocomplete="new-password"', 'col-12') ?>
<?= f_input('confirm_password', 'Confirm new password', '', 'password', 'required minlength="8" autocomplete="new-password"', 'col-12') ?>
<div class="col-12"><button class="btn btn-primary">Update password</button></div>
</form></div></div></div></div>
<?php layout_end();
