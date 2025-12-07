<?php
// config.php
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'umang'); // your MySQL password
define('DB_NAME', 'job_portal');

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    die('Failed to connect to MySQL: ' . $mysqli->connect_error);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Base URL for subfolder installs ----
$BASE_URL = '/job-portal-php'; // matches C:\xampp\htdocs\job-portal-php

function url($path = '') {
    global $BASE_URL;
    return rtrim($BASE_URL, '/') . '/' . ltrim($path, '/');
}

// ---- Auth helpers ----
function is_logged_in() { return isset($_SESSION['user_id']); }

function current_user() {
    return [
        'user_id' => $_SESSION['user_id'] ?? null,
        'name'    => $_SESSION['name'] ?? null,
        'email'   => $_SESSION['email'] ?? null,
        'role'    => $_SESSION['role'] ?? null
    ];
}

function require_role($role) {
    if (!is_logged_in() || $_SESSION['role'] !== $role) {
        header("Location: " . url('login.php'));
        exit;
    }
}

function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
