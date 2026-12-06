<?php layout_start('Job #' . $j['id'], 'jobs'); ?>
<a class="btn btn-outline-secondary btn-sm mb-3" href="<?= url('jobs') ?>">&larr; All jobs</a>
<div class="card mb-3"><div class="card-body">
<?php if ($j['status'] === 'Cancelled'): ?><div class="alert alert-secondary mb-0">This job was cancelled.</div><?php else: ?>
<div class="d-flex justify-content-between text-center">
<?php foreach ($steps as $i => $s): $done = $idx !== false && $i <= $idx; ?>
<div class="flex-fill"><div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center <?= $done ? 'bg-success text-white' : 'bg-light text-muted border' ?>" style="width:38px;height:38px"><?= $done ? '<i class="bi bi-check-lg"></i>' : $i + 1 ?></div><div class="small <?= $done ? 'fw-semibold' : 'text-muted' ?>"><?= e($s) ?></div></div>
<?php endforeach; ?></div><?php endif; ?></div></div>
<div class="row g-3"><div class="col-lg-6"><div class="card"><div class="card-body"><dl class="row mb-0">
<dt class="col-4">Company</dt><dd class="col-8"><?= e($j['company']) ?></dd>
<dt class="col-4">Route</dt><dd class="col-8"><?= e($j['pickup']) ?> → <?= e($j['dest']) ?></dd>
<dt class="col-4">Cargo</dt><dd class="col-8"><?= e($j['cargo_description']) ?></dd>
<dt class="col-4">Load</dt><dd class="col-8"><?= e($j['weight_tons']) ?> t · <?= e($j['distance_km']) ?> km</dd>
<dt class="col-4">Requested</dt><dd class="col-8"><?= e($j['requested_date']) ?></dd>
<dt class="col-4">Status</dt><dd class="col-8"><?= badge($j['status']) ?></dd></dl></div></div></div>
<div class="col-lg-6"><div class="card"><div class="card-body"><h2 class="h6">Dispatch</h2>
<?php foreach ($as as $a): ?><div class="border-bottom py-2"><?= e($a['dispatch_date']) ?> · <?= e($a['plate_no']) ?> · <?= e($a['driver']) ?> <?= badge($a['status']) ?></div><?php endforeach; if (!$as) echo '<p class="text-muted mb-0">No truck assigned yet.</p>'; ?>
<?php if ($canCancel): ?><form method="post" class="mt-3" onsubmit="return confirm('Cancel this job?')"><?= csrf_field() ?><input type="hidden" name="action" value="cancel"><input type="hidden" name="id" value="<?= $j['id'] ?>"><button class="btn btn-sm btn-outline-danger">Cancel job</button></form><?php endif; ?>
</div></div></div></div>
<?php layout_end();
