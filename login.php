<?php
session_start();
require_once "db.php";

$error = "";

if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
  header("Location: dashboard.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $student_id = trim($_POST["student_id"] ?? "");
  $password = $_POST["password"] ?? "";

  if ($student_id === "" || $password === "") {
    $error = "Both fields are required.";
  } else {
    // Check if student exists
    $stmt = $conn->prepare("SELECT id, name, password_hash FROM students WHERE student_id = ?");
    if (!$stmt) {
      $error = "Prepare failed: " . $conn->error;
    } else {
      $stmt->bind_param("s", $student_id);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($row = $result->fetch_assoc()) {
        $storedHash = $row["password_hash"];

        // Verify password
        if (password_verify($password, $storedHash)) {
          // Start session for state management
          $_SESSION["logged_in"] = true;
          $_SESSION["student_id"] = $student_id;
          $_SESSION["name"] = $row["name"];

          header("Location: dashboard.php");
          exit;
        } else {
          $error = "Invalid student_id or password.";
        }
      } else {
        $error = "Invalid student_id or password.";
      }
      $stmt->close();
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Login</title>
  <link rel="stylesheet" href="style.php">
</head>
<body>
  <h2>Student Login</h2>

  <?php if (isset($_GET["registered"])): ?>
    <p style="color:green;">Registered successfully! Please login.</p>
  <?php endif; ?>

  <?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
  <?php endif; ?>

  <form method="post">
    <label>Student ID</label><br/>
    <input type="text" name="student_id" required><br/><br/>

    <label>Password</label><br/>
    <input type="password" name="password" required><br/><br/>

    <button type="submit">Login</button>
  </form>

  <p>No account? <a href="register.php">Register</a></p>
</body>
</html>
