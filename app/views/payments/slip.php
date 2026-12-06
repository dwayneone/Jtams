<?php layout_start('Pay Slip #' . $p['id'], 'payments'); ?>
<div class="mb-3 no-print"><a class="btn btn-outline-secondary btn-sm" href="<?= url('payments') ?>">&larr; All payments</a> <button class="btn btn-outline-dark btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button></div>
<div class="card" style="max-width:760px"><div class="card-body">
<div class="d-flex justify-content-between"><div><h2 class="h5 mb-0"><?= e($p['driver']) ?></h2><div class="text-muted small">Licence <?= e($p['license_no']) ?></div></div><div class="text-end"><?= badge($p['status']) ?><div class="small text-muted">Period <?= e($p['period_start']) ?> – <?= e($p['period_end']) ?></div></div></div>
<table class="table table-sm mt-3"><thead><tr><th>Date</th><th>Truck</th><th class="text-end">Tons</th><th class="text-end">Km</th></tr></thead><tbody>
<?php foreach ($trips as $t): ?><tr><td><?= e($t['trip_date']) ?></td><td><?= e($t['plate_no']) ?></td><td class="text-end"><?= e($t['weight_tons']) ?></td><td class="text-end"><?= e($t['distance_km']) ?></td></tr><?php endforeach; ?></tbody></table>
<table class="table table-sm w-auto ms-auto mb-0">
<tr><td>Trips (<?= $p['trip_count'] ?>)</td><td class="text-end"><?= money($p['trip_amount']) ?></td></tr>
<tr><td>Weight (<?= e($p['total_weight']) ?> t)</td><td class="text-end"><?= money($p['weight_amount']) ?></td></tr>
<tr><td>Distance (<?= e($p['total_distance']) ?> km)</td><td class="text-end"><?= money($p['distance_amount']) ?></td></tr>
<tr class="fw-bold"><td>Total</td><td class="text-end"><?= money($p['total']) ?></td></tr></table></div></div>
<?php layout_end();
