<?php
// src/register.php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registration.php');
    exit;
}

$first = trim($_POST['first'] ?? '');
$last  = trim($_POST['last'] ?? '');
$gender= $_POST['gender'] ?? 'Other';
$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if (!$first || !$last || !$email || !$pass) {
    die('All fields are required.');
}

$hash = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT INTO tbl_users (user_firstname,user_lastname,user_gender,user_email,user_password) VALUES (?, ?, ?, ?, ?)');
try {
  $stmt->execute([$first,$last,$gender,$email,$hash]);
  header('Location: login.php?registered=1');
  exit;
} catch (PDOException $e) {
  if ($e->getCode() == 23000) die('Email already registered.');
  die('DB error: ' . $e->getMessage());
}
