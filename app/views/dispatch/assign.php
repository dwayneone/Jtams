<?php layout_start('Assign Truck & Driver', 'dispatch'); ?>
<div class="card mb-3"><div class="card-body"><form method="get" class="row g-3 align-items-end"><input type="hidden" name="page" value="dispatch"><input type="hidden" name="new" value="1">
<?= f_select('job', 'Job', $jobOpts, $jobId, 'onchange="this.form.submit()"', 'col-md-8') ?>
<?= f_input('date', 'Dispatch date', $date, 'date', 'min="' . today() . '" onchange="this.form.submit()"', 'col-md-4') ?></form>
<div class="small text-muted mt-2">Changing the job or date refreshes the lists below to only show trucks and drivers that are free and suitable.</div></div></div>
<?php if (!$jobs): ?><div class="alert alert-info">There are no approved jobs waiting for dispatch.</div><?php elseif ($sel): ?>
<div class="card"><div class="card-body"><form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="assign"><input type="hidden" name="job_id" value="<?= $jobId ?>"><input type="hidden" name="dispatch_date" value="<?= e($date) ?>">
<?= f_select('truck_id', 'Truck (free on ' . $date . ', capacity ≥ ' . $sel['weight_tons'] . ' t)', opts(array_map(fn($t) => ['id' => $t['id'], 'name' => $t['plate_no'] . ' — ' . $t['make_model'] . ' (' . $t['capacity_tons'] . ' t)'], $trucks), 'id', 'name', '— select truck —'), '', 'required') ?>
<?= f_select('driver_id', 'Driver (active, licence valid, free)', opts($drivers, 'id', 'name', '— select driver —'), '', 'required') ?>
<?php if (!$trucks || !$drivers): ?><div class="col-12"><div class="alert alert-warning mb-0">No <?= !$trucks ? 'suitable trucks' : '' ?><?= !$trucks && !$drivers ? ' or ' : '' ?><?= !$drivers ? 'available drivers' : '' ?> on this date. Try another date.</div></div><?php endif; ?>
<div class="col-12"><button class="btn btn-primary" <?= (!$trucks || !$drivers) ? 'disabled' : '' ?>>Assign &amp; schedule</button> <a class="btn btn-link" href="<?= url('dispatch') ?>">Cancel</a></div></form></div></div>
<?php endif; layout_end();
