<?php layout_start('Dashboard'); ?>
<p class="text-muted">Welcome back, <?= e($u['full_name']) ?>.</p>
<div class="row g-3 mb-4">
<?php foreach ($tiles as [$label, $n, $color, $link]): ?>
  <div class="col-6 col-lg-3"><a class="text-decoration-none text-body" href="<?= url($link) ?>">
    <div class="card stat h-100" style="border-left-color:var(--bs-<?= $color ?>)"><div class="card-body"><div class="num"><?= e($n) ?></div><div class="text-muted small mt-1"><?= e($label) ?></div></div></div></a></div>
<?php endforeach; ?>
</div>
<div class="row g-3">
<?php foreach ($charts as $id => [$title, $labels, $data, $type]): ?>
  <div class="col-lg-6"><div class="card h-100"><div class="card-body">
    <h2 class="h6"><?= e($title) ?></h2>
    <?php if (!$data): ?><p class="text-muted small mb-0">No data yet.</p><?php else: ?>
    <div style="height:260px"><canvas id="c_<?= e($id) ?>"></canvas></div><?php endif; ?>
  </div></div></div>
<?php endforeach; ?>
</div>
<?php if ($charts): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const charts = <?= json_encode($charts, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
const palette = ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6f42c1', '#0dcaf0'];
if (window.Chart) Object.entries(charts).forEach(([id, [title, labels, data, type]]) => {
  const el = document.getElementById('c_' + id); if (!el || !data.length) return;
  new Chart(el, { type, data: { labels, datasets: [{ data, backgroundColor: type === 'doughnut' ? palette : '#0d6efd' }] },
    options: { maintainAspectRatio: false, plugins: { legend: { display: type === 'doughnut' } }, scales: type === 'bar' ? { y: { beginAtZero: true } } : {} } });
});
</script>
<?php endif;
layout_end();
