<?php layout_start('Payment Rates');
?>
<div class="alert alert-info">Driver pay = trips × trip rate + tons × weight rate + km × distance rate, using the <strong>active</strong> rate of each type (only one per type can be active).
 Currently: <?= money($act['trip']) ?>/trip · <?= money($act['weight']) ?>/t · <?= money($act['distance']) ?>/km</div>
<div class="card mb-4"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Name</th><th>Type</th><th>Rate (J$)</th><th>Active</th><th></th></tr></thead><tbody>
<?php foreach ($list as $r): $f = 'r' . $r['id']; ?><tr>
<td><form id="<?= $f ?>" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"></form><input form="<?= $f ?>" class="form-control form-control-sm" name="name" value="<?= e($r['name']) ?>" required aria-label="Rate name"></td>
<td><select form="<?= $f ?>" class="form-select form-select-sm" name="rate_type" aria-label="Rate type"><?php foreach ($types as $k => $v) echo '<option value="' . $k . '"' . ($k === $r['rate_type'] ? ' selected' : '') . '>' . e($v) . '</option>'; ?></select></td>
<td><input form="<?= $f ?>" class="form-control form-control-sm" type="number" step="0.01" min="0" name="rate" value="<?= e($r['rate']) ?>" required aria-label="Rate (J$)"></td>
<td><input form="<?= $f ?>" class="form-check-input" type="checkbox" name="active" value="1" <?= $r['active'] ? 'checked' : '' ?> aria-label="Active"></td>
<td class="text-nowrap"><button form="<?= $f ?>" class="btn btn-sm btn-outline-primary" name="action" value="save"><i class="bi bi-check-lg"></i></button>
<button form="<?= $f ?>" class="btn btn-sm btn-outline-danger" name="action" value="delete" onclick="return confirm('Delete rate?')"><i class="bi bi-trash"></i></button></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="5" class="text-center text-muted py-4">No rates defined yet.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="card"><div class="card-body"><h2 class="h6">Add rate</h2><form method="post" class="row g-3 align-items-end"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="0">
<?= f_input('name', 'Name', '', 'text', 'required', 'col-md-4') ?><?= f_select('rate_type', 'Type', $types, 'trip', '', 'col-md-3') ?><?= f_input('rate', 'Rate (J$)', '', 'number', 'step="0.01" min="0" required', 'col-md-3') ?>
<div class="col-md-2"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="active" value="1" id="na" checked><label class="form-check-label" for="na">Active</label></div><button class="btn btn-primary w-100">Add</button></div></form></div></div>
<?php layout_end();
