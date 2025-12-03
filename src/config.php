<?php
// src/config.php
$host = getenv('DB_HOST') ?: '25rp18439_db';
$db   = getenv('DB_NAME') ?: '25rp18439_shareride_db';
$user = getenv('DB_USER') ?: 'appuser';
$pass = getenv('DB_PASS') ?: 'apppass';

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
  die('DB error: ' . $e->getMessage());
}
