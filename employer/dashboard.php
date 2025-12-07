<?php
require_once __DIR__ . '/../config.php';
require_role('employer'); // ✅ employer, not admin
include __DIR__ . '/../partials/header.php';
?>
<div class="card">
  <h2>Employer Dashboard</h2>
  <a class="btn primary" href="<?= url('employer/post_job.php') ?>">Post a Job</a>
  <a class="btn" href="<?= url('employer/jobs.php') ?>">Manage Jobs</a>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
