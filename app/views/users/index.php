<?php layout_start('Users & Roles'); ?>
<div class="d-flex justify-content-between mb-3"><div class="text-muted">Roles: Administrator, Dispatcher, HR, Company User.</div><a class="btn btn-primary" href="<?= url('users', ['new' => 1]) ?>"><i class="bi bi-plus-lg"></i> New user</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Username</th><th>Name</th><th>Role</th><th>Company</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($list as $r): ?><tr><td class="fw-semibold"><?= e($r['username']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e(ROLES[$r['role']] ?? $r['role']) ?></td><td><?= e($r['company']) ?></td><td><?= badge($r['active'] ? 'Active' : 'Inactive') ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= url('users', ['edit' => $r['id']]) ?>"><i class="bi bi-pencil"></i></a> <?php if ((int) $r['id'] !== (int) $me['id']) echo delete_btn('users', (int) $r['id'], 'Delete this user?'); ?></td></tr>
<?php endforeach; ?></tbody></table></div></div>
<?php layout_end();
