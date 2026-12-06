<?php layout_start($isCo ? 'My Service Requests (History)' : 'Service Requests'); ?>
<div class="d-flex flex-wrap gap-2 mb-3 justify-content-between">
<form class="d-flex gap-2" method="get"><input type="hidden" name="page" value="requests"><select class="form-select" name="status" onchange="this.form.submit()" aria-label="Filter by status"><option value="">All statuses</option><?php foreach (ServiceRequest::STATUSES as $s) echo '<option' . ($s === $st ? ' selected' : '') . '>' . $s . '</option>'; ?></select></form>
<?php if ($isCo): ?><a class="btn btn-primary" href="<?= url('requests', ['new' => 1]) ?>"><i class="bi bi-plus-lg"></i> New request</a><?php endif; ?></div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>#</th><?php if (!$isCo) echo '<th>Company</th>'; ?><th>Route</th><th>Cargo</th><th>Load</th><th>Date</th><th>Status</th><th><?= $isCo ? 'Note' : 'Decision' ?></th></tr></thead><tbody>
<?php foreach ($list as $r): ?><tr><td><?= $r['id'] ?></td><?php if (!$isCo) echo '<td>' . e($r['company']) . '</td>'; ?>
<td><?= e($r['pickup']) ?> → <?= e($r['dest']) ?></td><td><?= e($r['cargo_description']) ?><?php if ($r['attachment_file']): ?><div class="small"><a href="<?= url('requests', ['file' => $r['id']]) ?>"><i class="bi bi-paperclip"></i> <?= e($r['attachment_name']) ?></a></div><?php endif; ?></td><td><?= e($r['weight_tons']) ?> t<div class="small text-muted"><?= e($r['distance_km']) ?> km</div></td><td><?= e($r['requested_date']) ?></td>
<td><?= badge($r['status']) ?><?php if ($r['job_id']): ?><div class="small"><a href="<?= url('jobs', ['id' => $r['job_id']]) ?>">Job #<?= $r['job_id'] ?></a> · <?= e($r['job_status']) ?></div><?php endif; ?></td>
<td style="min-width:<?= $isCo ? '0' : '330px' ?>">
<?php if ($r['status'] === 'Pending' && !$isCo): ?>
<form method="post" class="d-flex gap-1"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
<input class="form-control form-control-sm" style="width:90px" type="number" step="0.1" min="0" name="distance_km" value="<?= e($r['distance_km']) ?>" title="Confirmed distance (km)" aria-label="Confirmed distance (km)">
<input class="form-control form-control-sm" name="note" placeholder="Note" maxlength="255" aria-label="Decision note">
<button class="btn btn-sm btn-success" name="action" value="approve">Approve</button><button class="btn btn-sm btn-danger" name="action" value="reject">Reject</button></form>
<?php elseif ($r['status'] === 'Pending' && $isCo): ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-outline-secondary" name="action" value="cancel">Cancel request</button></form>
<?php else: echo e($r['review_note']); endif; ?></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="8" class="text-center text-muted py-4">No service requests.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php layout_end();
