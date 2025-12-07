<?php
require_once __DIR__ . '/../config.php';
require_role('employer'); // ✅
include __DIR__ . '/../partials/header.php';

$msg=''; $err='';

// Ensure an employer has a company; for demo use the first company or create one
$company_id = null;
$res = $mysqli->query("SELECT company_id FROM Companies ORDER BY company_id LIMIT 1");
if ($row = $res->fetch_assoc()) { $company_id = (int)$row['company_id']; }
if (!$company_id) {
  $mysqli->query("INSERT INTO Companies (name,industry,location,website) VALUES ('Your Company','General','India','')");
  $company_id = $mysqli->insert_id;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $desc  = trim($_POST['description'] ?? '');
  $loc   = trim($_POST['location'] ?? '');
  $sal   = (float)($_POST['salary'] ?? 0);

  if (!$title) { $err = 'Title is required.'; }
  else {
    $stmt = $mysqli->prepare("INSERT INTO Jobs (company_id,title,description,location,salary) VALUES (?,?,?,?,?)");
    $stmt->bind_param("isssd", $company_id, $title, $desc, $loc, $sal);
    $stmt->execute(); $stmt->close();
    $msg = 'Job posted.';
  }
}
?>
<div class="card">
  <h2>Post a Job</h2>
  <?php if ($msg): ?><div class="success"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="notice"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <label>Title</label><input class="input" name="title" required/>
    <label>Description</label><textarea class="input" name="description" rows="5"></textarea>
    <label>Location</label><input class="input" name="location"/>
    <label>Salary (annual)</label><input class="input" type="number" name="salary" step="0.01"/>
    <button class="btn primary" type="submit">Create</button>
    <a class="btn" href="<?= url('employer/jobs.php') ?>">Back to Jobs</a>
  </form>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
