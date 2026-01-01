<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
  header("Location: login.php");
  exit;
}

$name = $_SESSION["name"] ?? "Student";
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.php">
</head>
<body>
  <h2>Dashboard</h2>
  <p>Welcome, <b><?php echo htmlspecialchars($name); ?></b>!</p>

  <ul>
    <li><a href="preference.php">Change Theme Preference (Cookie)</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>

  <p>This page is protected by session-based authentication.</p>
</body>
</html>
