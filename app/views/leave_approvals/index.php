<?php layout_start('Leave Approval Dashboard'); ?>
<div class="card mb-4"><div class="card-header bg-white fw-semibold">Pending requests (<?= count($pending) ?>)</div><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Days</th><th>Balance left</th><th>Reason</th><th style="min-width:260px">Decision</th></tr></thead><tbody>
<?php foreach ($pending as $r): ?>
<tr><td><a href="<?= url('employees', ['id' => $r['employee_id']]) ?>"><?= e($r['first_name'] . ' ' . $r['last_name']) ?></a><div class="small text-muted"><?= e($r['employee_no']) ?></div></td>
<td><?= e($r['type']) ?></td><td><?= e($r['start_date']) ?> → <?= e($r['end_date']) ?></td><td><?= $r['days'] ?></td><td><?= e($r['left']) ?></td><td><?= e($r['reason']) ?></td>
<td><form method="post" class="d-flex gap-1"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
<input class="form-control form-control-sm" name="note" placeholder="Note (optional)" maxlength="255" aria-label="Decision note">
<button class="btn btn-sm btn-success" name="action" value="approve">Approve</button>
<button class="btn btn-sm btn-danger" name="action" value="reject">Reject</button></form></td></tr>
<?php endforeach; if (!$pending): ?><tr><td colspan="7" class="text-center text-muted py-4">Nothing waiting for approval.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="card"><div class="card-header bg-white fw-semibold">Recently decided</div><div class="table-responsive"><table class="table table-sm mb-0">
<thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Days</th><th>Status</th><th>Note</th></tr></thead><tbody>
<?php foreach ($recent as $r): ?><tr><td><?= e($r['first_name'] . ' ' . $r['last_name']) ?></td><td><?= e($r['type']) ?></td><td><?= e($r['start_date']) ?> → <?= e($r['end_date']) ?></td><td><?= $r['days'] ?></td><td><?= badge($r['status']) ?></td><td><?= e($r['review_note']) ?></td></tr><?php endforeach; ?>
<?php if (!$recent): ?><tr><td colspan="6" class="text-center text-muted py-3">No decisions yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php layout_end();
