<?php layout_start('Departments & Leave Types');
?>
<div class="row g-4">
<div class="col-lg-6"><div class="card"><div class="card-header bg-white fw-semibold">Departments / Roles</div><div class="card-body">
<table class="table table-sm align-middle"><thead><tr><th>Name</th><th>Description</th><th>Staff</th><th></th></tr></thead><tbody>
<?php foreach ($depts as $d): ?><tr>
<td><form id="d<?= $d['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $d['id'] ?>"></form><input form="d<?= $d['id'] ?>" class="form-control form-control-sm" name="name" value="<?= e($d['name']) ?>" required aria-label="Department name"></td>
<td><input form="d<?= $d['id'] ?>" class="form-control form-control-sm" name="description" value="<?= e($d['description']) ?>" aria-label="Description"></td><td><?= $d['n'] ?></td>
<td class="text-nowrap"><button form="d<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary" name="action" value="dept_save" title="Save"><i class="bi bi-check-lg"></i></button>
<button form="d<?= $d['id'] ?>" class="btn btn-sm btn-outline-danger" name="action" value="dept_delete" onclick="return confirm('Delete department?')" title="Delete"><i class="bi bi-trash"></i></button></td></tr>
<?php endforeach; ?></tbody></table>
<form method="post" class="row g-2"><?= csrf_field() ?><input type="hidden" name="action" value="dept_save"><input type="hidden" name="id" value="0">
<div class="col-5"><input class="form-control form-control-sm" name="name" placeholder="New department" required aria-label="New department"></div>
<div class="col-5"><input class="form-control form-control-sm" name="description" placeholder="Description" aria-label="Description"></div>
<div class="col-2"><button class="btn btn-sm btn-primary w-100">Add</button></div></form></div></div></div>
<div class="col-lg-6"><div class="card"><div class="card-header bg-white fw-semibold">Leave types (annual allowance)</div><div class="card-body">
<table class="table table-sm align-middle"><thead><tr><th>Name</th><th>Days / year</th><th></th></tr></thead><tbody>
<?php foreach ($types as $t): ?><tr>
<td><form id="t<?= $t['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $t['id'] ?>"></form><input form="t<?= $t['id'] ?>" class="form-control form-control-sm" name="name" value="<?= e($t['name']) ?>" required aria-label="Leave type name"></td>
<td><input form="t<?= $t['id'] ?>" class="form-control form-control-sm" type="number" min="0" name="days_allowed" value="<?= $t['days_allowed'] ?>" required aria-label="Days per year"></td>
<td class="text-nowrap"><button form="t<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary" name="action" value="type_save"><i class="bi bi-check-lg"></i></button>
<button form="t<?= $t['id'] ?>" class="btn btn-sm btn-outline-danger" name="action" value="type_delete" onclick="return confirm('Delete leave type?')"><i class="bi bi-trash"></i></button></td></tr>
<?php endforeach; ?></tbody></table>
<p class="small text-muted">0 days = no limit enforced.</p>
<form method="post" class="row g-2"><?= csrf_field() ?><input type="hidden" name="action" value="type_save"><input type="hidden" name="id" value="0">
<div class="col-6"><input class="form-control form-control-sm" name="name" placeholder="New leave type" required aria-label="New leave type"></div>
<div class="col-4"><input class="form-control form-control-sm" type="number" min="0" name="days_allowed" placeholder="Days" required aria-label="Days per year"></div>
<div class="col-2"><button class="btn btn-sm btn-primary w-100">Add</button></div></form></div></div></div>
</div>
<?php layout_end();
