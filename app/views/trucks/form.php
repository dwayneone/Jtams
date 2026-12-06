<?php layout_start($t['id'] ? 'Edit Truck' : 'Register Truck', 'trucks'); ?>
<div class="card"><div class="card-body"><form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
<?= f_input('plate_no', 'Plate number', $t['plate_no'], 'text', 'required') ?>
<?= f_input('make_model', 'Make / model', $t['make_model']) ?>
<?= f_input('capacity_tons', 'Capacity (tons)', $t['capacity_tons'], 'number', 'step="0.01" min="0.01" required') ?>
<?= f_select('status', 'Status', $t['status'] === 'On Dispatch' ? ['On Dispatch' => 'On Dispatch (auto)'] + $statuses : $statuses, $t['status']) ?>
<div class="col-12"><button class="btn btn-primary">Save</button> <a class="btn btn-link" href="<?= url('trucks') ?>">Cancel</a></div></form></div></div>
<?php layout_end();
