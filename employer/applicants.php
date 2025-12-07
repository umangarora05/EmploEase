<?php
require_once __DIR__ . '/../config.php';
require_role('employer'); // ✅
include __DIR__ . '/../partials/header.php';

$job_id = (int)($_GET['job_id'] ?? 0);
$stmt = $mysqli->prepare("SELECT title FROM Jobs WHERE job_id=?");
$stmt->bind_param("i", $job_id); $stmt->execute();
$title = ($stmt->get_result()->fetch_assoc()['title'] ?? ''); $stmt->close();

$q = $mysqli->prepare("
  SELECT a.app_id,a.status,a.app_date,u.name,u.email,u.phone
  FROM Applications a JOIN Users u ON a.user_id=u.user_id
  WHERE a.job_id=? ORDER BY a.app_date DESC
");
$q->bind_param("i", $job_id); $q->execute(); $res = $q->get_result();
?>
<div class="card">
  <h2>Applicants for: <?= e($title) ?></h2>
  <table class="table">
    <thead><tr><th>Candidate</th><th>Email</th><th>Phone</th><th>Status</th><th>Applied</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while($row=$res->fetch_assoc()): ?>
        <tr>
          <td><?= e($row['name']) ?></td>
          <td><?= e($row['email']) ?></td>
          <td><?= e($row['phone']) ?></td>
          <td><span class="badge"><?= e($row['status']) ?></span></td>
          <td><?= e($row['app_date']) ?></td>
          <td>
            <form method="post" action="<?= url('employer/schedule_interview.php') ?>" style="display:flex;gap:6px;align-items:center">
              <input type="hidden" name="app_id" value="<?= (int)$row['app_id'] ?>"/>
              <input class="input" type="datetime-local" name="interview_date" required/>
              <input class="input" name="interviewer_name" placeholder="Interviewer" required/>
              <button class="btn primary" type="submit">Schedule</button>
            </form>
          </td>
        </tr>
      <?php endwhile; $q->close(); ?>
    </tbody>
  </table>
  <a class="btn" href="<?= url('employer/jobs.php') ?>">Back to Jobs</a>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
