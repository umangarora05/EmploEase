<?php // partials/header.php ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Job Portal</title>
  <link rel="stylesheet" href="<?= url('assets/styles.css') ?>"/>
</head>
<body>
  <div class="nav">
    <div class="brand"><a href="<?= url('') ?>">EmploEase</a></div>
    <div>
      <?php if (is_logged_in()): $u=current_user(); ?>
        <span class="badge">Hi, <?= e($u['name']) ?> (<?= e($u['role']) ?>)</span>
        <?php if ($u['role']==='jobseeker'): ?>
          <a class="btn" href="<?= url('seeker/dashboard.php') ?>">Seeker</a>
        <?php elseif ($u['role']==='employer'): ?>
          <a class="btn" href="<?= url('employer/dashboard.php') ?>">Employer</a>
        <?php else: ?>
          <a class="btn" href="<?= url('admin/dashboard.php') ?>">Admin</a>
        <?php endif; ?>
        <a class="btn" href="<?= url('logout.php') ?>">Logout</a>
      <?php else: ?>
        <a class="btn" href="<?= url('login.php') ?>">Login</a>
        <a class="btn primary" href="<?= url('register.php') ?>">Register</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="container">
