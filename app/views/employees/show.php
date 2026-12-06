<?php layout_start($emp['first_name'] . ' ' . $emp['last_name'], 'employees'); ?>
<div class="mb-3 no-print"><a class="btn btn-outline-secondary btn-sm" href="<?= url('employees') ?>">&larr; All employees</a>
 <a class="btn btn-primary btn-sm" href="<?= url('employees', ['edit' => $emp['id']]) ?>">Edit</a></div>
<div class="row g-3">
<div class="col-lg-5"><div class="card"><div class="card-body"><h2 class="h6">Profile</h2><dl class="row mb-0">
<dt class="col-4">Employee #</dt><dd class="col-8"><?= e($emp['employee_no']) ?></dd>
<dt class="col-4">Status</dt><dd class="col-8"><?= badge($emp['status']) ?></dd>
<dt class="col-4">Department</dt><dd class="col-8"><?= e($emp['dept'] ?: '—') ?></dd>
<dt class="col-4">Role</dt><dd class="col-8"><?= e($emp['job_title'] ?: '—') ?></dd>
<dt class="col-4">Hired</dt><dd class="col-8"><?= e($emp['hire_date']) ?></dd>
<dt class="col-4">Email</dt><dd class="col-8"><?= e($emp['email']) ?></dd>
<dt class="col-4">Phone</dt><dd class="col-8"><?= e($emp['phone'] ?: '—') ?></dd>
<dt class="col-4">Address</dt><dd class="col-8"><?= e($emp['address'] ?: '—') ?></dd></dl></div></div>
<div class="card mt-3"><div class="card-body"><h2 class="h6">Leave balance (<?= date('Y') ?>)</h2>
<table class="table table-sm mb-0"><thead><tr><th>Type</th><th>Allowed</th><th>Used</th><th>Pending</th><th>Left</th></tr></thead><tbody>
<?php foreach ($bal as $b): ?><tr><td><?= e($b['type']) ?></td><td><?= $b['allowed'] ?></td><td><?= $b['used'] ?></td><td><?= $b['pending'] ?></td><td><strong><?= $b['remaining'] ?></strong></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<div class="col-lg-7"><div class="card"><div class="card-body"><h2 class="h6">Work history</h2>
<table class="table table-sm"><thead><tr><th>Date</th><th>Event</th><th>Notes</th></tr></thead><tbody>
<?php foreach ($hist as $h): ?><tr><td><?= e($h['event_date']) ?></td><td><?= e($h['event']) ?></td><td><?= e($h['notes']) ?></td></tr><?php endforeach; ?>
<?php if (!$hist): ?><tr><td colspan="3" class="text-muted">No history.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="card mt-3"><div class="card-body"><h2 class="h6">Leave history</h2>
<table class="table table-sm"><thead><tr><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th></tr></thead><tbody>
<?php foreach ($leaves as $l): ?><tr><td><?= e($l['type']) ?></td><td><?= e($l['start_date']) ?></td><td><?= e($l['end_date']) ?></td><td><?= $l['days'] ?></td><td><?= badge($l['status']) ?></td></tr><?php endforeach; ?>
<?php if (!$leaves): ?><tr><td colspan="5" class="text-muted">No leave requests.</td></tr><?php endif; ?></tbody></table></div></div></div>
</div>
<?php layout_end();
