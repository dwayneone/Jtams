<?php layout_start('Employees'); ?>
<div class="d-flex flex-wrap gap-2 mb-3 justify-content-between">
<form class="d-flex flex-wrap gap-2" method="get"><input type="hidden" name="page" value="employees">
 <input class="form-control" style="width:220px" name="q" placeholder="Search name, #, email" value="<?= e($search) ?>" aria-label="Search employees">
 <select class="form-select" style="width:180px" name="dept" aria-label="Filter by department"><?php foreach (opts($depts, 'id', 'name', 'All departments') as $k => $v) echo '<option value="' . e($k) . '"' . ((string) $k === $dep ? ' selected' : '') . '>' . e($v) . '</option>'; ?></select>
 <select class="form-select" style="width:150px" name="status" aria-label="Filter by status"><option value="">All statuses</option><?php foreach ($statuses as $s) echo '<option' . ($s === $st ? ' selected' : '') . '>' . e($s) . '</option>'; ?></select>
 <button class="btn btn-outline-primary">Filter</button></form>
<a class="btn btn-primary" href="<?= url('employees', ['new' => 1]) ?>"><i class="bi bi-plus-lg"></i> Register employee</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>#</th><th>Name</th><th>Department</th><th>Role</th><th>Hired</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($list as $r): ?><tr>
<td><?= e($r['employee_no']) ?></td><td><a href="<?= url('employees', ['id' => $r['id']]) ?>"><?= e($r['first_name'] . ' ' . $r['last_name']) ?></a></td>
<td><?= e($r['dept'] ?: '—') ?></td><td><?= e($r['job_title']) ?></td><td><?= e($r['hire_date']) ?></td><td><?= badge($r['status']) ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= url('employees', ['edit' => $r['id']]) ?>"><i class="bi bi-pencil"></i></a> <?= delete_btn('employees', (int) $r['id'], 'Delete this employee?') ?></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="7" class="text-center text-muted py-4">No employees found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php layout_end();
