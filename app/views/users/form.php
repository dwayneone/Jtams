<?php layout_start($r['id'] ? 'Edit User' : 'New User', 'users'); ?>
<div class="card"><div class="card-body"><form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
<?= f_input('username', 'Username', $r['username'], 'text', 'required') ?><?= f_input('full_name', 'Full name', $r['full_name'], 'text', 'required') ?>
<?= f_input('email', 'Email', $r['email'], 'email') ?>
<?= f_input('password', $r['id'] ? 'New password (leave blank to keep)' : 'Password', '', 'password', ($r['id'] ? '' : 'required ') . 'minlength="8" autocomplete="new-password"') ?>
<?= f_select('role', 'Role', ROLES, $r['role']) ?>
<?= f_select('employee_id', 'Linked employee (staff roles; enables own leave requests)', opts($emps, 'id', 'label', '— none —'), $r['employee_id']) ?>
<?= f_select('company_id', 'Company (company users)', opts($companies, 'id', 'name', '— none —'), $r['company_id']) ?>
<div class="col-md-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="active" value="1" id="act" <?= $r['active'] ? 'checked' : '' ?>><label class="form-check-label" for="act">Account active</label></div></div>
<div class="col-12"><button class="btn btn-primary">Save</button> <a class="btn btn-link" href="<?= url('users') ?>">Cancel</a></div></form></div></div>
<?php layout_end();
