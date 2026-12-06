<?php layout_start('Dispatch Management'); ?>
<div class="card mb-4"><div class="card-header bg-white fw-semibold d-flex justify-content-between"><span>Dispatch queue — approved jobs awaiting a truck (<?= count($queue) ?>)</span>
<a class="btn btn-sm btn-primary" href="<?= url('dispatch', ['new' => 1]) ?>">Assign</a></div>
<div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Job</th><th>Company</th><th>Route</th><th>Load</th><th>Wanted</th><th></th></tr></thead><tbody>
<?php foreach ($queue as $j): ?><tr><td>#<?= $j['id'] ?></td><td><?= e($j['company']) ?></td><td><?= e($j['pickup']) ?> → <?= e($j['dest']) ?></td><td><?= e($j['weight_tons']) ?> t</td><td><?= e($j['requested_date']) ?></td>
<td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= url('dispatch', ['new' => 1, 'job' => $j['id']]) ?>">Assign truck</a></td></tr>
<?php endforeach; if (!$queue): ?><tr><td colspan="6" class="text-muted text-center py-3">Queue is empty.</td></tr><?php endif; ?></tbody></table></div></div>

<div class="card mb-4"><div class="card-header bg-white fw-semibold">Availability on
 <form class="d-inline" method="get"><input type="hidden" name="page" value="dispatch"><input type="date" name="avail" value="<?= e($avDate) ?>" class="form-control form-control-sm d-inline-block" style="width:auto" onchange="this.form.submit()" aria-label="Availability date"></form></div>
<div class="card-body row">
<div class="col-md-6"><div class="fw-semibold mb-1">Free trucks</div><?php foreach ($freeTrucks as $t) echo '<span class="badge bg-success me-1">' . e($t['plate_no']) . ' · ' . e($t['capacity_tons']) . 't</span>'; if (!$freeTrucks) echo '<span class="text-muted">None</span>'; ?></div>
<div class="col-md-6"><div class="fw-semibold mb-1">Free drivers</div><?php foreach ($freeDrivers as $d) echo '<span class="badge bg-success me-1">' . e($d['name']) . '</span>'; if (!$freeDrivers) echo '<span class="text-muted">None</span>'; ?></div></div></div>

<form class="d-flex flex-wrap gap-2 mb-3" method="get"><input type="hidden" name="page" value="dispatch">
<input type="date" class="form-control" style="width:160px" name="from" value="<?= e($from) ?>" aria-label="From date"><input type="date" class="form-control" style="width:160px" name="to" value="<?= e($to) ?>" aria-label="To date">
<select class="form-select" style="width:160px" name="status" aria-label="Filter by status"><option value="">All statuses</option><?php foreach (Dispatch::STATUSES as $s) echo '<option' . ($s === $st ? ' selected' : '') . '>' . $s . '</option>'; ?></select>
<button class="btn btn-outline-primary">Filter</button></form>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Date</th><th>Job</th><th>Company / route</th><th>Truck</th><th>Driver</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($list as $a): ?><tr><td><?= e($a['dispatch_date']) ?></td><td>#<?= $a['job_id'] ?></td>
<td><?= e($a['company']) ?><div class="small text-muted"><?= e($a['pickup']) ?> → <?= e($a['dest']) ?> · <?= e($a['weight_tons']) ?> t</div></td>
<td><?= e($a['plate_no']) ?></td><td><?= e($a['driver']) ?></td><td><?= badge($a['status']) ?></td>
<td class="text-end text-nowrap"><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $a['id'] ?>">
<?php if ($a['status'] === 'Scheduled'): ?><button class="btn btn-sm btn-primary" name="action" value="start">Start</button><?php endif; ?>
<?php if ($a['status'] === 'In Transit'): ?><button class="btn btn-sm btn-success" name="action" value="complete">Complete</button><?php endif; ?>
<?php if (in_array($a['status'], ['Scheduled', 'In Transit'], true)): ?><button class="btn btn-sm btn-outline-danger" name="action" value="cancel" onclick="return confirm('Cancel this assignment?')">Cancel</button><?php endif; ?></form></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="7" class="text-center text-muted py-4">No dispatches in this range.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php layout_end();
