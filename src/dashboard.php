<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}
?>
<!doctype html>
<html><body>
  <h1>Welcome, <?=htmlspecialchars($_SESSION['user_firstname'])?></h1>
  <p>Logged in.</p>
  <a href="logout.php">Logout</a>
</body></html>
