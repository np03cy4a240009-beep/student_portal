<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
  header("Location: login.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $theme = $_POST["theme"] ?? "light";
  if ($theme !== "light" && $theme !== "dark") {
    $theme = "light";
  }

  // set cookie for 30 days
  setcookie("theme", $theme, time() + (86400 * 30), "/");

  // Redirect so the cookie is used cleanly after setting
  header("Location: preference.php");
  exit;
}

$currentTheme = $_COOKIE["theme"] ?? "light";
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Preference</title>
  <link rel="stylesheet" href="style.php">
</head>
<body>
  <h2>Theme Preference</h2>
  <p>Current theme: <b><?php echo htmlspecialchars($currentTheme); ?></b></p>

  <form method="post">
    <label>Select theme:</label><br/>
    <select name="theme">
      <option value="light" <?php if ($currentTheme === "light") echo "selected"; ?>>Light mode</option>
      <option value="dark" <?php if ($currentTheme === "dark") echo "selected"; ?>>Dark mode</option>
    </select>
    <br/><br/>
    <button type="submit">Save</button>
  </form>

  <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
