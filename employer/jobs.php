<?php
require_once __DIR__ . '/../config.php';
require_role('employer'); // ✅
include __DIR__ . '/../partials/header.php';

$res = $mysqli->query("
  SELECT j.job_id, j.title, j.location, j.salary, j.status,
         (SELECT COUNT(*) FROM Applications a WHERE a.job_id=j.job_id) AS apps
  FROM Jobs j
  ORDER BY j.posted_date DESC
");
?>
<div class="card">
  <h2>My Jobs</h2>
  <a class="btn" href="<?= url('employer/post_job.php') ?>">Post a Job</a>
  <table class="table" style="margin-top:12px">
    <thead><tr><th>Title</th><th>Location</th><th>Salary</th><th>Status</th><th>Apps</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while($row=$res->fetch_assoc()): ?>
        <tr>
          <td><?= e($row['title']) ?></td>
          <td><?= e($row['location']) ?></td>
          <td>₹<?= number_format($row['salary'] ?? 0) ?></td>
          <td><span class="badge"><?= e($row['status']) ?></span></td>
          <td><?= (int)$row['apps'] ?></td>
          <td>
            <a class="btn" href="<?= url('employer/applicants.php?job_id='.(int)$row['job_id']) ?>">Applicants</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
