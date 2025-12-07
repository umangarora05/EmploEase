<?php
require_once __DIR__ . '/../config.php';
require_role('employer');

$app_id      = (int)($_POST['app_id'] ?? 0);
$interviewer = trim($_POST['interviewer_name'] ?? '');
$raw         = trim($_POST['interview_date'] ?? '');

// Normalize to "Y-m-d H:i:s"
$dt_mysql = null;
if ($raw !== '') {
  // Common inputs: "YYYY-MM-DDTHH:MM" or "YYYY-MM-DD HH:MM" (optionally with :SS)
  $raw = str_replace('T', ' ', $raw);

  // If seconds missing, add :00
  if (preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}$/', $raw)) {
    $raw .= ':00';
  }

  // Validate with DateTime
  $dt = DateTime::createFromFormat('Y-m-d H:i:s', $raw);
  if ($dt && $dt->format('Y-m-d H:i:s') === $raw) {
    $dt_mysql = $raw;
  }
}

if (!$app_id || !$interviewer || !$dt_mysql) {
  // Invalid input -> back with message
  $back = $_SERVER['HTTP_REFERER'] ?? url('employer/jobs.php');
  $qs = (str_contains($back, '?') ? '&' : '?') . 'err=' . urlencode('Invalid date/time. Use the picker.');
  header('Location: ' . $back . $qs);
  exit;
}

// Insert
$stmt = $mysqli->prepare("INSERT INTO Interview_Schedule (app_id, interviewer_name, interview_date) VALUES (?,?,?)");
$stmt->bind_param("iss", $app_id, $interviewer, $dt_mysql);
$stmt->execute();
$stmt->close();

// Back with success
$back = $_SERVER['HTTP_REFERER'] ?? url('employer/jobs.php');
$qs = (str_contains($back, '?') ? '&' : '?') . 'msg=' . urlencode('Interview scheduled');
header('Location: ' . $back . $qs);
exit;
