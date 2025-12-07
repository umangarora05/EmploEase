<?php require_once __DIR__ . '/../config.php'; require_role('admin'); include __DIR__ . '/../partials/header.php';
$stats = [
  'users' => $mysqli->query("SELECT COUNT(*) c FROM Users")->fetch_assoc()['c'],
  'jobs'  => $mysqli->query("SELECT COUNT(*) c FROM Jobs")->fetch_assoc()['c'],
  'apps'  => $mysqli->query("SELECT COUNT(*) c FROM Applications")->fetch_assoc()['c'],
];
$view = $mysqli->query("SELECT * FROM view_applications_per_job ORDER BY total_applications DESC");
?>
<div class="card">
  <h2>Admin Dashboard</h2>
  <div class="grid">
    <div class="card"><h3>Total Users</h3><div style="font-size:28px;font-weight:700"><?= (int)$stats['users'] ?></div></div>
    <div class="card"><h3>Total Jobs</h3><div style="font-size:28px;font-weight:700"><?= (int)$stats['jobs'] ?></div></div>
    <div class="card"><h3>Total Applications</h3><div style="font-size:28px;font-weight:700"><?= (int)$stats['apps'] ?></div></div>
  </div>
</div>
<div class="card">
  <h3>Applications per Job (view)</h3>
  <table class="table">
    <thead><tr><th>Job</th><th>Total Applications</th></tr></thead>
    <tbody>
      <?php while($r=$view->fetch_assoc()): ?>
        <tr><td><?= e($r['job_title']) ?></td><td><?= (int)$r['total_applications'] ?></td></tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
