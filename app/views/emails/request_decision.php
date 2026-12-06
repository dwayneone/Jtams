<div style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#212529;max-width:560px">
<h2 style="color:<?= $status === 'Approved' ? '#198754' : '#dc3545' ?>;margin:0 0 12px">Service request #<?= (int) $r['id'] ?> <?= e(strtolower($status)) ?></h2>
<p>Hello <?= e($name) ?>,</p>
<p>Your trucking service request has been <strong><?= e(strtolower($status)) ?></strong>.</p>
<table style="border-collapse:collapse;font-size:14px">
<tr><td style="padding:4px 12px 4px 0;color:#6c757d">Route</td><td><?= e($r['pickup']) ?> → <?= e($r['dest']) ?></td></tr>
<tr><td style="padding:4px 12px 4px 0;color:#6c757d">Cargo</td><td><?= e($r['cargo_description']) ?></td></tr>
<tr><td style="padding:4px 12px 4px 0;color:#6c757d">Load</td><td><?= e($r['weight_tons']) ?> t</td></tr>
<tr><td style="padding:4px 12px 4px 0;color:#6c757d">Requested date</td><td><?= e($r['requested_date']) ?></td></tr>
<?php if ($note): ?><tr><td style="padding:4px 12px 4px 0;color:#6c757d">Note from dispatch</td><td><?= e($note) ?></td></tr><?php endif; ?>
</table>
<p><?= $status === 'Approved' ? 'The job is now in our dispatch queue. You can follow its progress under Job Tracking.' : 'You can submit a new request with different details at any time.' ?></p>
<p><a href="<?= e($appUrl) ?>/index.php?page=requests" style="display:inline-block;background:#0d6efd;color:#fff;padding:8px 16px;border-radius:4px;text-decoration:none">View my requests</a></p>
</div>
