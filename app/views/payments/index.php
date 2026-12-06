<?php layout_start('Driver Payments');
?>
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card stat" style="border-left-color:var(--bs-danger)"><div class="card-body"><div class="num"><?= money($sum['pending']) ?></div><div class="text-muted small">Pending payments</div></div></div></div>
<div class="col-md-4"><div class="card stat" style="border-left-color:var(--bs-success)"><div class="card-body"><div class="num"><?= money($sum['paid']) ?></div><div class="text-muted small">Paid to date</div></div></div></div>
<div class="col-md-4"><div class="card stat"><div class="card-body"><div class="num"><?= $unpaidTrips ?></div><div class="text-muted small">Trips not yet paid</div></div></div></div></div>

<div class="card mb-4"><div class="card-header bg-white fw-semibold">Payroll calculator</div><div class="card-body">
<form method="get" class="row g-3 align-items-end"><input type="hidden" name="page" value="payments">
<?= f_select('driver_id', 'Driver', opts($drivers, 'id', 'name', '— select driver —'), $did, 'required', 'col-md-4') ?>
<?= f_input('from', 'From', $f, 'date', 'required', 'col-md-3') ?><?= f_input('to', 'To', $t, 'date', 'required', 'col-md-3') ?>
<div class="col-md-2"><button class="btn btn-primary w-100">Calculate</button></div></form>
<?php if ($preview): $c = $preview['calc']; ?>
<hr><div class="row"><div class="col-lg-7"><table class="table table-sm"><thead><tr><th>Date</th><th class="text-end">Tons</th><th class="text-end">Km</th></tr></thead><tbody>
<?php foreach ($preview['trips'] as $tr): ?><tr><td><?= e($tr['trip_date']) ?></td><td class="text-end"><?= e($tr['weight_tons']) ?></td><td class="text-end"><?= e($tr['distance_km']) ?></td></tr><?php endforeach;
if (!$preview['trips']) echo '<tr><td colspan="3" class="text-muted">No unpaid trips in this period.</td></tr>'; ?></tbody></table></div>
<div class="col-lg-5"><table class="table table-sm">
<tr><td>Trips: <?= $c['count'] ?> × <?= money($rate['trip']) ?></td><td class="text-end"><?= money($c['trip_amount']) ?></td></tr>
<tr><td>Weight: <?= e($c['weight']) ?> t × <?= money($rate['weight']) ?></td><td class="text-end"><?= money($c['weight_amount']) ?></td></tr>
<tr><td>Distance: <?= e($c['distance']) ?> km × <?= money($rate['distance']) ?></td><td class="text-end"><?= money($c['distance_amount']) ?></td></tr>
<tr class="fw-bold"><td>Total payable</td><td class="text-end"><?= money($c['total']) ?></td></tr></table>
<?php if ($c['count']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="generate"><input type="hidden" name="driver_id" value="<?= $did ?>"><input type="hidden" name="from" value="<?= e($f) ?>"><input type="hidden" name="to" value="<?= e($t) ?>"><button class="btn btn-success">Generate payment</button></form><?php endif; ?></div></div>
<?php endif; ?></div></div>

<div class="card"><div class="card-header bg-white fw-semibold">Payment summary</div><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>#</th><th>Driver</th><th>Period</th><th class="text-end">Trips</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($list as $x): ?><tr><td><?= $x['id'] ?></td><td><?= e($x['driver']) ?></td><td><?= e($x['period_start']) ?> – <?= e($x['period_end']) ?></td><td class="text-end"><?= $x['trip_count'] ?></td><td class="text-end"><?= money($x['total']) ?></td><td><?= badge($x['status']) ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="<?= url('payments', ['view' => $x['id']]) ?>">Slip</a>
<?php if ($x['status'] === 'Pending'): ?><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="btn btn-sm btn-success" name="action" value="paid">Mark paid</button> <button class="btn btn-sm btn-outline-danger" name="action" value="void" onclick="return confirm('Void this payment?')">Void</button></form><?php endif; ?></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="7" class="text-center text-muted py-4">No payments generated yet.</td></tr><?php endif; ?></tbody></table></div></div>
<?php layout_end();
