<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Account created successfully! Please login.";
        header("Location: login.php");
        exit();
    } else {
        $error = "Username already exists!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - SecureNotes</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>📝 Create Account</h1>

  <?php 
  if (!empty($error)) {
      echo "<div class='message error'>$error</div>";
  }
  ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Choose username" required>
    <input type="password" name="password" placeholder="Choose password" required>
    <button type="submit">Register</button>
  </form>
  <p style="text-align:center; margin-top:10px;">Already have an account? 
     <a href="login.php" style="color:#ff758c;">Login here</a>
  </p>
</div>
</body>
</html>
