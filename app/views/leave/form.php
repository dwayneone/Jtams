<?php layout_start('New Leave Request', 'leave');
if (!$manager && !$linked) { echo '<div class="alert alert-warning">Your account is not linked to an employee record. Ask an administrator to link it.</div>'; layout_end(); return; } ?>
<div class="card"><div class="card-body"><form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="submit">
<?php if ($manager) echo f_select('employee_id', 'Employee', opts($emps, 'id', 'label', '— select —'), $v['employee_id'], 'required'); ?>
<?= f_select('leave_type_id', 'Leave type', opts($types), $v['leave_type_id'], 'required') ?>
<?= f_input('start_date', 'Start date', $v['start_date'], 'date', 'required') ?>
<?= f_input('end_date', 'End date', $v['end_date'], 'date', 'required') ?>
<div class="col-12 text-muted">Working days requested: <strong id="leaveDays">–</strong> (weekends excluded)</div>
<?= f_text('reason', 'Reason (optional)', $v['reason'], 'maxlength="255"') ?>
<div class="col-12"><button class="btn btn-primary">Submit request</button> <a class="btn btn-link" href="<?= url('leave') ?>">Cancel</a></div>
</form></div></div>
<?php if ($ownBalance): ?>
<div class="card mt-3"><div class="card-body"><h2 class="h6">Your leave balance (<?= date('Y') ?>)</h2>
<?php foreach ($ownBalance as $b): ?><span class="me-3"><?= e($b['type']) ?>: <strong><?= $b['remaining'] ?></strong>/<?= $b['allowed'] ?></span><?php endforeach; ?></div></div>
<?php endif;
layout_end();
