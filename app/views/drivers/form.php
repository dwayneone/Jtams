<?php layout_start($r['id'] ? 'Edit Driver' : 'Register Driver', 'drivers'); ?>
<div class="card"><div class="card-body"><form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
<?= f_input('name', 'Full name', $r['name'], 'text', 'required') ?>
<?= f_select('employee_id', 'Linked employee record', opts($emps, 'id', 'label', '— none —'), $r['employee_id']) ?>
<?= f_input('license_no', 'Driver licence #', $r['license_no'], 'text', 'required') ?>
<?= f_input('license_expiry', 'Licence expiry', $r['license_expiry'], 'date', 'required') ?>
<?= f_input('phone', 'Phone', $r['phone']) ?>
<?= f_select('status', 'Status', ['Active' => 'Active', 'Inactive' => 'Inactive'], $r['status']) ?>
<div class="col-12"><button class="btn btn-primary">Save</button> <a class="btn btn-link" href="<?= url('drivers') ?>">Cancel</a></div></form></div></div>
<?php layout_end();
