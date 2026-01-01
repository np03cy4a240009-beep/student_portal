<?php
session_start();
require_once "db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $student_id = trim($_POST["student_id"] ?? "");
  $name = trim($_POST["name"] ?? "");
  $password = $_POST["password"] ?? "";

  if ($student_id === "" || $name === "" || $password === "") {
    $error = "All fields are required.";
  } else {
    // Hash password
    $hash = password_hash($password, PASSWORD_BCRYPT);

    // Insert using prepared statement
    $stmt = $conn->prepare("INSERT INTO students (student_id, name, password_hash) VALUES (?, ?, ?)");
    if (!$stmt) {
      $error = "Prepare failed: " . $conn->error;
    } else {
      $stmt->bind_param("sss", $student_id, $name, $hash);

      if ($stmt->execute()) {
        // Redirect to login after success
        header("Location: login.php?registered=1");
        exit;
      } else {
        // Handle duplicate student_id nicely
        if ($conn->errno === 1062) {
          $error = "That student_id is already registered.";
        } else {
          $error = "Registration failed: " . $stmt->error;
        }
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
  <title>Register</title>
  <link rel="stylesheet" href="style.php">
</head>
<body>
  <h2>Student Register</h2>

  <?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
  <?php endif; ?>

  <form method="post">
    <label>Student ID</label><br/>
    <input type="text" name="student_id" required><br/><br/>

    <label>Name</label><br/>
    <input type="text" name="name" required><br/><br/>

    <label>Password</label><br/>
    <input type="password" name="password" required><br/><br/>

    <button type="submit">Register</button>
  </form>

  <p>Already have an account? <a href="login.php">Login</a></p>
</body>
</html>
