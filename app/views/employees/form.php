<?php layout_start($emp['id'] ? 'Edit Employee' : 'Register Employee', 'employees'); ?>
<div class="card"><div class="card-body"><form method="post" class="row g-3"><?= csrf_field() ?>
<input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $emp['id'] ?>">
<?= f_input('first_name', 'First name', $emp['first_name'], 'text', 'required') ?>
<?= f_input('last_name', 'Last name', $emp['last_name'], 'text', 'required') ?>
<?= f_input('email', 'Email', $emp['email'], 'email', 'required') ?>
<?= f_input('phone', 'Phone', $emp['phone']) ?>
<?= f_input('address', 'Address', $emp['address'], 'text', '', 'col-12') ?>
<?= f_select('department_id', 'Department', opts($depts, 'id', 'name', '— none —'), $emp['department_id']) ?>
<?= f_input('job_title', 'Role / Job title', $emp['job_title']) ?>
<?= f_input('hire_date', 'Hire date', $emp['hire_date'], 'date', 'required') ?>
<?= f_select('status', 'Status', $statuses, $emp['status']) ?>
<div class="col-12"><button class="btn btn-primary">Save</button> <a class="btn btn-link" href="<?= url('employees') ?>">Cancel</a></div>
</form></div></div>
<?php layout_end();
