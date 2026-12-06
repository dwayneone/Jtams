<?php layout_start('Reports');
?>
<div class="card mb-4 no-print"><div class="card-body"><form method="post" action="<?= url('reports') ?>" class="row g-3 align-items-end"><?= csrf_field() ?>
<?= f_select('type', 'Report', ['' => '— choose report —'] + array_map(fn($c) => $c[0], $allowed), $type, 'required', 'col-md-4') ?>
<?= f_input('from', 'From', $from, 'date', '', 'col-md-3') ?><?= f_input('to', 'To', $to, 'date', '', 'col-md-3') ?>
<div class="col-md-2"><button class="btn btn-primary w-100">Run</button></div></form>
<div class="small text-muted mt-2">Date range applies to leave, performance, dispatch and payment reports.</div></div></div>

<?php if ($result): ?>
<div class="card mb-4"><div class="card-header bg-white d-flex justify-content-between align-items-center"><span class="fw-semibold"><?= e($allowed[$type][0]) ?> <span class="text-muted fw-normal">(<?= count($result[1]) ?> rows)</span></span>
<span class="no-print"><a class="btn btn-sm btn-outline-success" href="<?= url('reports', ['type' => $type, 'from' => $from, 'to' => $to, 'export' => 'csv']) ?>"><i class="bi bi-filetype-csv"></i> CSV</a>
<button class="btn btn-sm btn-outline-dark" onclick="window.print()"><i class="bi bi-printer"></i> Print</button></span></div>
<div class="table-responsive"><table class="table table-sm table-striped mb-0"><thead><tr><?php foreach ($result[0] as $h) echo '<th>' . e($h) . '</th>'; ?></tr></thead><tbody>
<?php foreach ($result[1] as $line): echo '<tr>'; foreach ($line as $c) echo '<td>' . e($c) . '</td>'; echo '</tr>'; endforeach;
if (!$result[1]) echo '<tr><td colspan="' . count($result[0]) . '" class="text-center text-muted py-3">No data for the selected criteria.</td></tr>'; ?></tbody></table></div></div>
<?php endif; ?>

<div class="card no-print"><div class="card-header bg-white fw-semibold">Recently generated</div><div class="table-responsive"><table class="table table-sm mb-0">
<thead><tr><th>When</th><th>Report</th><th>Range</th><th>Rows</th><th>By</th></tr></thead><tbody>
<?php foreach ($history as $h): ?><tr><td><?= e($h['created_at']) ?></td><td><?= e($h['title']) ?></td><td><?= e($h['date_from']) ?> – <?= e($h['date_to']) ?></td><td><?= $h['row_count'] ?></td><td><?= e($h['full_name']) ?></td></tr>
<?php endforeach; if (!$history): ?><tr><td colspan="5" class="text-muted text-center py-3">No reports generated yet.</td></tr><?php endif; ?></tbody></table></div></div>
<?php layout_end();
