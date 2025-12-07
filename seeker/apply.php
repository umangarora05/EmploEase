<?php
require_once __DIR__ . '/../config.php';
require_role('jobseeker');

$user = current_user();
$job_id = (int)($_POST['job_id'] ?? 0);

if ($job_id > 0) {
  if ($stmt = $mysqli->prepare("INSERT INTO Applications (user_id,job_id) VALUES (?,?)")) {
    $stmt->bind_param("ii", $user['user_id'], $job_id);
    @$stmt->execute(); // ignore duplicate errors due to unique(user_id, job_id)
    $stmt->close();
  }
}
header("Location: " . url('seeker/applications.php'));
exit;
