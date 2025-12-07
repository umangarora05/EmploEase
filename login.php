<?php
require_once __DIR__ . '/config.php';
include __DIR__ . '/partials/header.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';

  if ($stmt = $mysqli->prepare("SELECT user_id,name,email,password,role FROM Users WHERE email=? LIMIT 1")) {
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
      $hash = $row['password'];
      $ok = password_verify($pass, $hash) || ($pass === $hash);
      if ($ok) {
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['name']    = $row['name'];
        $_SESSION['email']   = $row['email'];
        $_SESSION['role']    = $row['role'];

        if ($row['role'] === 'jobseeker') {
          header("Location: " . url('seeker/dashboard.php'));
        } elseif ($row['role'] === 'employer') {
          header("Location: " . url('employer/dashboard.php'));
        } else {
          header("Location: " . url('admin/dashboard.php'));
        }
        exit;
      } else { $err = 'Invalid email or password.'; }
    } else { $err = 'Invalid email or password.'; }
    $stmt->close();
  } else { $err = 'DB error.'; }
}
?>
<div class="card">
  <h2>Login</h2>
  <?php if ($err): ?><div class="notice"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <label>Email</label>
    <input class="input" type="email" name="email" required/>
    <label>Password</label>
    <input class="input" type="password" name="password" required/>
    <button class="btn primary" type="submit" style="margin-top: 20px;">Sign in</button>
  </form>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
