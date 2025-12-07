<?php
require_once __DIR__ . '/../config.php';
require_role('jobseeker');
include __DIR__ . '/../partials/header.php';

$msg=''; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['resume'])) {
  $f = $_FILES['resume'];
  if ($f['error']===UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['pdf','doc','docx'])) { $err='Only PDF/DOC/DOCX allowed.'; }
    else {
      $destdir = __DIR__ . '/../uploads';
      if(!is_dir($destdir)) mkdir($destdir,0777,true);
      $fname = 'resume_' . time() . '_' . preg_replace('/\W+/', '', $f['name']);
      $dest = $destdir . '/' . $fname;
      move_uploaded_file($f['tmp_name'], $dest);
      $link = url('uploads/' . $fname); // store web path; adjust if you prefer absolute FS path

      $uid = current_user()['user_id'];
      $stmt=$mysqli->prepare("INSERT INTO Resumes (user_id,file_link) VALUES (?,?)");
      $stmt->bind_param("is", $uid, $link);
      $stmt->execute(); $stmt->close();
      $msg='Resume uploaded.';
    }
  } else { $err='Upload failed.'; }
}
?>
<div class="card">
  <h2>Upload Resume</h2>
  <?php if ($msg): ?><div class="success"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="notice"><?= e($err) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <input class="input" type="file" name="resume" required/>
    <button class="btn primary" type="submit" style="margin-top: 12px;">Upload</button>
  </form>
  <a class="btn" href="<?= url('seeker/dashboard.php') ?>" style="margin-top:12px">Back to Dashboard</a>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
