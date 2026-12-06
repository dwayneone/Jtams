<?php layout_start($manager ? 'Leave Requests' : 'My Leave Requests'); ?>
<div class="d-flex flex-wrap gap-2 mb-3 justify-content-between">
<form class="d-flex gap-2" method="get"><input type="hidden" name="page" value="leave">
<select class="form-select" name="status" onchange="this.form.submit()" aria-label="Filter by status"><option value="">All statuses</option><?php foreach (LeaveRequest::STATUSES as $s) echo '<option' . ($s === $st ? ' selected' : '') . '>' . $s . '</option>'; ?></select></form>
<a class="btn btn-primary" href="<?= url('leave', ['new' => 1]) ?>"><i class="bi bi-plus-lg"></i> New request</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><?php if ($manager) echo '<th>Employee</th>'; ?><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Reason</th><th>Status</th><th>Note</th><th></th></tr></thead><tbody>
<?php foreach ($list as $r): ?><tr>
<?php if ($manager): ?><td><a href="<?= url('employees', ['id' => $r['employee_id']]) ?>"><?= e($r['first_name'] . ' ' . $r['last_name']) ?></a></td><?php endif; ?>
<td><?= e($r['type']) ?></td><td><?= e($r['start_date']) ?></td><td><?= e($r['end_date']) ?></td><td><?= $r['days'] ?></td><td><?= e($r['reason']) ?></td><td><?= badge($r['status']) ?></td><td><?= e($r['review_note']) ?></td>
<td class="text-end"><?php if ($r['status'] === 'Pending'): ?><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="action" value="cancel"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-outline-secondary">Cancel</button></form><?php endif; ?></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="9" class="text-center text-muted py-4">No leave requests.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php layout_end();
