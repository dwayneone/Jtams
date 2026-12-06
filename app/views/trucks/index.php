<?php layout_start('Trucks'); ?>
<div class="d-flex justify-content-between mb-3"><div class="text-muted">Availability is updated automatically as dispatches start and finish.</div>
<a class="btn btn-primary" href="<?= url('trucks', ['new' => 1]) ?>"><i class="bi bi-plus-lg"></i> Register truck</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Plate</th><th>Make / model</th><th>Capacity (t)</th><th>Status</th><th>Next dispatch</th><th></th></tr></thead><tbody>
<?php foreach ($list as $t): ?><tr><td class="fw-semibold"><?= e($t['plate_no']) ?></td><td><?= e($t['make_model']) ?></td><td><?= e($t['capacity_tons']) ?></td><td><?= badge($t['status']) ?></td><td><?= e($t['next_dispatch'] ?: '—') ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= url('trucks', ['edit' => $t['id']]) ?>"><i class="bi bi-pencil"></i></a> <?= delete_btn('trucks', (int) $t['id'], 'Delete this truck?') ?></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="6" class="text-center text-muted py-4">No trucks registered.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php layout_end();
