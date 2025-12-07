<?php require_once __DIR__ . '/config.php'; include __DIR__ . '/partials/header.php';
$msg=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $role = $_POST['role'] ?? 'jobseeker';
  $pass = $_POST['password'] ?? '';
  if(!$name || !$email || !$pass){ $err='All fields are required.'; }
  else {
    $hash = password_hash($pass, PASSWORD_BCRYPT);
    if ($stmt = $mysqli->prepare("INSERT INTO Users (name,email,password,role,phone) VALUES (?,?,?,?,?)")) {
      $stmt->bind_param("sssss",$name,$email,$hash,$role,$phone);
      if($stmt->execute()){
        $msg = 'Account created. You can now login.';
      } else { $err = 'Email already exists.'; }
      $stmt->close();
    } else { $err='DB error.'; }
  }
}
?>
<div class="card">
  <h2>Create account</h2>
  <?php if($msg): ?><div class="success"><?= e($msg) ?></div><?php endif; ?>
  <?php if($err): ?><div class="notice"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <label>Name</label>
    <input class="input" name="name" required/>
    <label>Email</label>
    <input class="input" type="email" name="email" required/>
    <label>Phone</label>
    <input class="input" name="phone"/>
    <label>Role</label>
    <select class="input" name="role">
      <option value="jobseeker">Jobseeker</option>
      <option value="employer">Employer</option>
    </select>
    <label>Password</label>
    <input class="input" type="password" name="password" minlength="3" required/>
    <button class="btn primary" type="submit">Register</button>
  </form>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
