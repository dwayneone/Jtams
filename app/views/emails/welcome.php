<div style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#212529;max-width:560px">
<h2 style="color:#0d6efd;margin:0 0 12px">Welcome to JTAMS</h2>
<p>Hello <?= e($name) ?>,</p>
<p>Your company account for <strong><?= e($company) ?></strong> has been created on the Jamaica Trucking Administrative Management System.</p>
<p>You can now sign in with the username <strong><?= e($username) ?></strong> to submit trucking service requests, manage your pickup and delivery locations, and track your deliveries.</p>
<p><a href="<?= e($appUrl) ?>/index.php?page=login" style="display:inline-block;background:#0d6efd;color:#fff;padding:8px 16px;border-radius:4px;text-decoration:none">Sign in to JTAMS</a></p>
<p style="color:#6c757d;font-size:12px">If you did not create this account, please contact us so we can disable it.</p>
</div>
