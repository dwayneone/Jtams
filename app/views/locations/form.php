<?php layout_start($l['id'] ? 'Edit Location' : 'Add Location', 'locations'); ?>
<div class="card"><div class="card-body"><form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
<?= f_input('name', 'Location name', $l['name'], 'text', 'required') ?>
<?= f_select('parish', 'Parish', ['' => '— select —'] + array_combine($parishes, $parishes), $l['parish']) ?>
<?= f_input('address', 'Address', $l['address'], 'text', '', 'col-12') ?>
<?php if (!$isCo) echo f_select('company_id', 'Belongs to', opts($companies, 'id', 'name', 'Shared (all companies)'), $l['company_id']); ?>
<div class="col-12"><button class="btn btn-primary">Save</button> <a class="btn btn-link" href="<?= url('locations') ?>">Cancel</a></div></form></div></div>
<?php layout_end();
