<?php layout_start('Job Tracking'); ?>
<form class="d-flex gap-2 mb-3" method="get"><input type="hidden" name="page" value="jobs"><select class="form-select" style="width:200px" name="status" onchange="this.form.submit()" aria-label="Filter by status"><option value="">All statuses</option><?php foreach (Job::STATUSES as $s) echo '<option' . ($s === $st ? ' selected' : '') . '>' . $s . '</option>'; ?></select></form>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Job</th><?php if (!$isCo) echo '<th>Company</th>'; ?><th>Route</th><th>Cargo</th><th>Load</th><th>Wanted</th><th>Status</th></tr></thead><tbody>
<?php foreach ($list as $j): ?><tr><td><a href="<?= url('jobs', ['id' => $j['id']]) ?>">#<?= $j['id'] ?></a></td><?php if (!$isCo) echo '<td>' . e($j['company']) . '</td>'; ?>
<td><?= e($j['pickup']) ?> → <?= e($j['dest']) ?></td><td><?= e($j['cargo_description']) ?></td><td><?= e($j['weight_tons']) ?> t</td><td><?= e($j['requested_date']) ?></td><td><?= badge($j['status']) ?></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="7" class="text-center text-muted py-4">No jobs.</td></tr><?php endif; ?></tbody></table></div></div>
<?php layout_end();
