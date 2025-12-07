<?php
require_once __DIR__ . '/../config.php';
require_role('jobseeker');
include __DIR__ . '/../partials/header.php';
?>
<div class="card">
  <h2>Seeker Dashboard</h2>
  <a class="btn primary" href="<?= url('seeker/jobs.php') ?>">Browse Jobs</a>
  <a class="btn" href="<?= url('seeker/applications.php') ?>">My Applications</a>
  <a class="btn" href="<?= url('seeker/upload_resume.php') ?>">Upload Resume</a>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
