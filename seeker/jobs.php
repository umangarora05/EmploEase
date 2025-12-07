<?php
require_once __DIR__ . '/../config.php';
require_role('jobseeker');
include __DIR__ . '/../partials/header.php';

$search = trim($_GET['q'] ?? '');
$sql = "SELECT j.job_id, j.title, j.description, j.location, j.salary, j.status, c.name AS company
        FROM Jobs j JOIN Companies c ON j.company_id = c.company_id
        WHERE j.status='open' ";
$params = []; $types='';
if ($search) {
  $sql .= " AND (j.title LIKE CONCAT('%',?,'%') OR j.location LIKE CONCAT('%',?,'%') OR c.name LIKE CONCAT('%',?,'%'))";
  $params = [$search,$search,$search]; $types='sss';
}
$sql .= " ORDER BY j.posted_date DESC";
$stmt = $mysqli->prepare($sql);
if ($types) { $stmt->bind_param($types, ...$params); }
$stmt->execute(); $res = $stmt->get_result();
?>
<div class="card">
  <h2>Open Jobs</h2>
  <form method="get" style="display:flex;gap:8px;align-items:center;margin-bottom:12px">
    <input class="input" name="q" value="<?= e($search) ?>" placeholder="Search title, company, location"/>
    <button class="btn">Search</button>
  </form>
  <div class="grid">
    <?php while($row=$res->fetch_assoc()): ?>
      <div class="card">
        <h3><?= e($row['title']) ?> <span class="badge"><?= e($row['company']) ?></span></h3>
        <div><?= e($row['location']) ?> • ₹<?= number_format($row['salary'] ?? 0) ?></div>
        <p><?= e(mb_strimwidth($row['description'],0,160,'...')) ?></p>
        <form method="post" action="<?= url('seeker/apply.php') ?>">
          <input type="hidden" name="job_id" value="<?= (int)$row['job_id'] ?>"/>
          <button class="btn primary" type="submit">Apply</button>
        </form>
      </div>
    <?php endwhile; $stmt->close(); ?>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
