<?php require_once __DIR__ . '/config.php'; include __DIR__ . '/partials/header.php'; ?>
<div class="card">
  <h1>Welcome to the EmploEase</h1>
  <p>Find your next role or hire great talent. Use the sample accounts below or create your own.</p>
  <ul>
    
  </ul>
  <div style="margin-top:12px">
    <a class="btn primary" href="<?= url('login.php') ?>">Login</a>
    <a class="btn" href="<?= url('register.php') ?>">Create account</a>
  </div>
</div>

<div class="grid">
  <div class="card">
    <h3>For Jobseekers</h3>
    <p>Create profile, upload resume, browse open roles and apply in one click.</p>
  </div>
  <div class="card">
    <h3>For Employers</h3>
    <p>Post jobs, manage applicants, and schedule interviews with ease.</p>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
