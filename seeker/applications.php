<?php
require_once __DIR__ . '/../config.php';
require_role('jobseeker');
include __DIR__ . '/../partials/header.php';

$user = current_user();
$stmt = $mysqli->prepare("SELECT a.app_id, a.status, a.app_date, j.title, c.name AS company
                          FROM Applications a
                          JOIN Jobs j ON a.job_id=j.job_id
                          JOIN Companies c ON j.company_id=c.company_id
                          WHERE a.user_id=? ORDER BY a.app_date DESC");
$stmt->bind_param("i", $user['user_id']);
$stmt->execute(); $res = $stmt->get_result();
?>
<div class="card">
  <h2>My Applications</h2>
  <table class="table">
    <thead><tr><th>Job</th><th>Company</th><th>Status</th><th>Applied</th></tr></thead>
    <tbody>
      <?php while($row=$res->fetch_assoc()): ?>
        <tr>
          <td><?= e($row['title']) ?></td>
          <td><?= e($row['company']) ?></td>
          <td><span class="badge"><?= e($row['status']) ?></span></td>
          <td><?= e($row['app_date']) ?></td>
        </tr>
      <?php endwhile; $stmt->close(); ?>
    </tbody>
  </table>
  <a class="btn" href="<?= url('seeker/jobs.php') ?>">Back to Jobs</a>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
