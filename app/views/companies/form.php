<?php layout_start($c['id'] ? 'Edit Company' : 'Register Company', 'companies'); ?>
<div class="card"><div class="card-body"><form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
<?= f_input('name', 'Company name', $c['name'], 'text', 'required') ?><?= f_input('contact_person', 'Contact person', $c['contact_person']) ?>
<?= f_input('email', 'Email', $c['email'], 'email') ?><?= f_input('phone', 'Phone', $c['phone']) ?>
<?= f_input('address', 'Address', $c['address'], 'text', '', 'col-12') ?>
<div class="col-12"><button class="btn btn-primary">Save</button> <a class="btn btn-link" href="<?= url('companies') ?>">Cancel</a></div></form></div></div>
<?php layout_end();
