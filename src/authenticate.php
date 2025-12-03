<?php
require 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: login.php');
  exit;
}

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM tbl_users WHERE user_email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($pass, $user['user_password'])) {
  $_SESSION['user_id'] = $user['user_id'];
  $_SESSION['user_firstname'] = $user['user_firstname'];
  header('Location: dashboard.php');
  exit;
} else {
  header('Location: login.php?error=1');
  exit;
}
