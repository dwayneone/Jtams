<?php layout_start('New Service Request', 'requests'); ?>
<div class="card"><div class="card-body"><form method="post" class="row g-3" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="submit">
<?= f_select('pickup_location_id', 'Pickup location', opts($locs, 'id', 'label', '— select —'), $v['pickup_location_id'], 'required') ?>
<?= f_select('dest_location_id', 'Destination', opts($locs, 'id', 'label', '— select —'), $v['dest_location_id'], 'required') ?>
<?= f_input('cargo_description', 'Cargo / load information', $v['cargo_description'], 'text', 'required maxlength="255"', 'col-12') ?>
<?= f_input('weight_tons', 'Estimated weight (tons)', $v['weight_tons'], 'number', 'step="0.01" min="0.01" required', 'col-md-4') ?>
<?= f_input('distance_km', 'Estimated distance (km)', $v['distance_km'], 'number', 'step="0.1" min="0"', 'col-md-4') ?>
<?= f_input('requested_date', 'Requested date', $v['requested_date'], 'date', 'required min="' . today() . '"', 'col-md-4') ?>
<?= f_input('attachment', 'Supporting document (optional — PDF, JPG or PNG, max ' . $maxMb . ' MB)', '', 'file', 'accept=".pdf,.jpg,.jpeg,.png" data-max-bytes="' . (int) $maxBytes . '"', 'col-12') ?>
<div class="col-12 small text-muted">Need a new pickup point or destination? <a href="<?= url('locations', ['new' => 1]) ?>">Add a location</a> first. Dispatch will confirm the distance when reviewing.</div>
<div class="col-12"><button class="btn btn-primary">Submit request</button> <a class="btn btn-link" href="<?= url('requests') ?>">Cancel</a></div></form></div></div>
<?php layout_end();
