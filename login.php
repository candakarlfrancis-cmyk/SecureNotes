<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hashed_password);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && password_verify($password, $hashed_password)) {
        $_SESSION['user_id'] = $id;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - SecureNotes</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>🔒 SecureNotes Login</h1>

  <?php 
  if (!empty($_SESSION['success'])) {
      echo "<div class='message success'>" . $_SESSION['success'] . "</div>";
      unset($_SESSION['success']);
  }
  if (!empty($error)) {
      echo "<div class='message error'>$error</div>";
  }
  ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Enter username" required>
    <input type="password" name="password" placeholder="Enter password" required>
    <button type="submit">Login</button>
  </form>
  <p style="text-align:center; margin-top:10px;">No account? 
     <a href="register.php" style="color:#ff758c;">Register here</a>
  </p>
</div>
</body>
</html>
