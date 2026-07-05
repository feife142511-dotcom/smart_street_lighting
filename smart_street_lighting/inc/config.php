<?php

$DB_HOST = '127.0.0.1';
$DB_NAME = 'smart_street_lighting';
$DB_USER = 'root';
$DB_PASS = '12345678'; 

$pdo = null;
try {
  $dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (Throwable $e) {
  http_response_code(500);
  echo "Database connection failed. Please create the database and import schema.sql\n";
  exit;
}

session_start();
if (!isset($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

function csrf_check() {
  if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf'], $token)) {
      http_response_code(403);
      echo "CSRF check failed";
      exit;
    }
  }
}

function require_login() {
  if (!isset($_SESSION['uid'])) {
    header("Location: /login.php");
    exit;
  }
}

function is_admin() {
  return (($_SESSION['role'] ?? '') === 'ADMIN');
}
