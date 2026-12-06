<?php layout_start('Something went wrong'); ?>
<div class="alert alert-danger">Sorry, something went wrong while processing your request. The problem has been logged. Please try again, or contact the administrator if it continues.</div>
<p><a class="btn btn-outline-secondary btn-sm" href="<?= url('dashboard') ?>">&larr; Back to dashboard</a></p>
<?php layout_end();
