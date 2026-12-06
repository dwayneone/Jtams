<?php layout_start($isCo ? 'My Company Profile' : 'Companies'); ?>
<?php if (!$isCo): ?><div class="d-flex justify-content-end mb-3"><a class="btn btn-primary" href="<?= url('companies', ['new' => 1]) ?>"><i class="bi bi-plus-lg"></i> Register company</a></div><?php endif; ?>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Company</th><th>Contact</th><th>Email</th><th>Phone</th><th>Address</th><?php if (!$isCo) echo '<th>Requests</th>'; ?><th></th></tr></thead><tbody>
<?php foreach ($list as $c): ?><tr><td class="fw-semibold"><?= e($c['name']) ?></td><td><?= e($c['contact_person']) ?></td><td><?= e($c['email']) ?></td><td><?= e($c['phone']) ?></td><td><?= e($c['address']) ?></td>
<?php if (!$isCo) echo '<td>' . (int) $c['reqs'] . '</td>'; ?>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= url('companies', ['edit' => $c['id']]) ?>"><i class="bi bi-pencil"></i></a> <?php if (!$isCo) echo delete_btn('companies', (int) $c['id'], 'Delete this company?'); ?></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="7" class="text-center text-muted py-4">No companies.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php layout_end();
