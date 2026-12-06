<?php layout_start('Daily / Weekly Rosters'); ?>
<div class="d-flex flex-wrap gap-2 mb-3 justify-content-between no-print">
<div class="btn-group">
 <a class="btn btn-outline-primary <?= $view === 'week' ? 'active' : '' ?>" href="<?= url('rosters', ['view' => 'week', 'start' => $start]) ?>">Weekly</a>
 <a class="btn btn-outline-primary <?= $view === 'day' ? 'active' : '' ?>" href="<?= url('rosters', ['view' => 'day', 'day' => $day]) ?>">Daily</a></div>
<div class="btn-group">
<?php if ($view === 'week'): ?><a class="btn btn-outline-secondary" href="<?= url('rosters', ['view' => 'week', 'start' => ymd($start, '-7 days')]) ?>">&laquo; Prev</a><a class="btn btn-outline-secondary" href="<?= url('rosters', ['view' => 'week']) ?>">This week</a><a class="btn btn-outline-secondary" href="<?= url('rosters', ['view' => 'week', 'start' => ymd($start, '+7 days')]) ?>">Next &raquo;</a>
<?php else: ?><a class="btn btn-outline-secondary" href="<?= url('rosters', ['view' => 'day', 'day' => ymd($day, '-1 day')]) ?>">&laquo; Prev</a><a class="btn btn-outline-secondary" href="<?= url('rosters', ['view' => 'day']) ?>">Today</a><a class="btn btn-outline-secondary" href="<?= url('rosters', ['view' => 'day', 'day' => ymd($day, '+1 day')]) ?>">Next &raquo;</a><?php endif; ?></div>
<button class="btn btn-outline-dark" onclick="window.print()"><i class="bi bi-printer"></i> Print</button></div>

<h2 class="h5"><?= $view === 'week' ? 'Week of ' . e($start) . ' – ' . e($to) : e(date('l, j F Y', strtotime($day))) ?></h2>
<div class="row g-3 mb-4">
<?php foreach ($days as $d): ?><div class="<?= $view === 'week' ? 'col-md-6 col-xl-4' : 'col-12' ?>"><div class="card h-100"><div class="card-header bg-white fw-semibold <?= $d === today() ? 'text-primary' : '' ?>"><?= e(date('D j M', strtotime($d))) ?></div>
<ul class="list-group list-group-flush">
<?php foreach ($byDay[$d] ?? [] as $x): ?><li class="list-group-item d-flex justify-content-between align-items-center"><div><strong><?= e($x['driver']) ?></strong> <?= $x['plate_no'] ? '· ' . e($x['plate_no']) : '' ?> <span class="ms-1"><?= badge($x['shift']) ?></span><div class="small text-muted"><?= e($x['notes']) ?></div></div>
<form method="post" class="no-print"><?= csrf_field() ?><?php foreach ($keep as $k => $v) echo '<input type="hidden" name="' . $k . '" value="' . e($v) . '">'; ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="btn btn-sm btn-outline-danger" aria-label="Remove entry"><i class="bi bi-x"></i></button></form></li>
<?php endforeach; if (empty($byDay[$d])): ?><li class="list-group-item text-muted">No entries</li><?php endif; ?></ul></div></div>
<?php endforeach; ?></div>

<div class="row g-3 no-print">
<div class="col-lg-6"><div class="card"><div class="card-body"><h2 class="h6">Roster generator</h2>
<p class="small text-muted">Builds roster entries for the period from scheduled dispatch assignments. Optionally adds active drivers (not on approved leave) as standby on weekdays.</p>
<form method="post" class="row g-2"><?= csrf_field() ?><input type="hidden" name="action" value="generate"><?php foreach ($keep as $k => $v) echo '<input type="hidden" name="' . $k . '" value="' . e($v) . '">'; ?>
<?= f_input('from', 'From', $from, 'date', 'required', 'col-6') ?><?= f_input('to', 'To', $to, 'date', 'required', 'col-6') ?>
<div class="col-12 form-check ms-2"><input class="form-check-input" type="checkbox" name="standby" value="1" id="sb" checked><label class="form-check-label" for="sb">Add standby drivers for unassigned weekdays</label></div>
<div class="col-12"><button class="btn btn-primary">Generate roster</button></div></form></div></div></div>
<div class="col-lg-6"><div class="card"><div class="card-body"><h2 class="h6">Add entry manually</h2>
<form method="post" class="row g-2"><?= csrf_field() ?><input type="hidden" name="action" value="add"><?php foreach ($keep as $k => $v) echo '<input type="hidden" name="' . $k . '" value="' . e($v) . '">'; ?>
<?= f_input('roster_date', 'Date', $from, 'date', 'required', 'col-6') ?>
<?= f_select('shift', 'Shift', Roster::SHIFTS, 'Day', '', 'col-6') ?>
<?= f_select('driver_id', 'Driver', opts($drivers, 'id', 'name', '— driver —'), '', 'required', 'col-6') ?>
<?= f_select('truck_id', 'Truck', opts(array_map(fn($t) => ['id' => $t['id'], 'name' => $t['plate_no']], $trucks), 'id', 'name', '— none —'), '', '', 'col-6') ?>
<?= f_input('notes', 'Notes', '', 'text', '', 'col-12') ?>
<div class="col-12"><button class="btn btn-outline-primary">Add</button></div></form></div></div></div>
</div>
<?php layout_end();
