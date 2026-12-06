<?php layout_start('Drivers'); ?>
<div class="d-flex justify-content-end mb-3"><a class="btn btn-primary" href="<?= url('drivers', ['new' => 1]) ?>"><i class="bi bi-plus-lg"></i> Register driver</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Name</th><th>Licence #</th><th>Expiry</th><th>Phone</th><th>Status</th><th>Active jobs</th><th>Trips</th><th></th></tr></thead><tbody>
<?php foreach ($list as $r): ?>
<tr><td class="fw-semibold"><?= e($r['name']) ?></td><td><?= e($r['license_no']) ?></td>
<td><?= e($r['license_expiry']) ?> <?= $r['expired'] ? '<span class="badge bg-danger">Expired</span>' : ($r['expiring'] ? '<span class="badge bg-warning text-dark">Expiring</span>' : '') ?></td>
<td><?= e($r['phone']) ?></td><td><?= badge($r['status']) ?></td><td><?= $r['active'] ?></td><td><?= $r['trips'] ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= url('drivers', ['edit' => $r['id']]) ?>"><i class="bi bi-pencil"></i></a> <?= delete_btn('drivers', (int) $r['id'], 'Delete this driver?') ?></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="8" class="text-center text-muted py-4">No drivers registered.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php layout_end();
