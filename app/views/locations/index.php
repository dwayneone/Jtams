<?php layout_start('Locations & Destinations'); ?>
<div class="d-flex justify-content-between mb-3"><div class="text-muted">Pickup points and destinations used on service requests.</div>
<a class="btn btn-primary" href="<?= url('locations', ['new' => 1]) ?>"><i class="bi bi-plus-lg"></i> Add location</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Name</th><th>Parish</th><th>Address</th><th>Owner</th><th></th></tr></thead><tbody>
<?php foreach ($list as $l): ?><tr><td class="fw-semibold"><?= e($l['name']) ?></td><td><?= e($l['parish']) ?></td><td><?= e($l['address']) ?></td><td><?= e($l['company'] ?: 'Shared') ?></td>
<td class="text-end text-nowrap"><?php if ($l['can_edit']): ?><a class="btn btn-sm btn-outline-primary" href="<?= url('locations', ['edit' => $l['id']]) ?>"><i class="bi bi-pencil"></i></a> <?= delete_btn('locations', (int) $l['id'], 'Delete this location?') ?><?php endif; ?></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="5" class="text-center text-muted py-4">No locations yet.</td></tr><?php endif; ?></tbody></table></div></div>
<?php layout_end();
