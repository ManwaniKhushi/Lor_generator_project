<?php
session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
if (isset($_SESSION['role'])) {
  if ($_SESSION['role'] === 'admin') {
    header("Location: Admin/dashboard.php");
    exit();
  } elseif ($_SESSION['role'] === 'faculty') {
    header("Location: Faculty/dashboard.php");
    exit();
  } elseif ($_SESSION['role'] === 'student') {
    header("Location: Student/dashboard.php");
    exit();
  }
}?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Form</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
 <h1>Welcome to LOR Portal</h1>
  <div class="app">
  </div>
  <div class="card">
    <h2>Login</h2>
    <form action="login.php" method="POST">
      <input type="text" 
             name="username" 
             placeholder="Enter Username"
             required>
      <input type="password" 
             name="password" 
             placeholder="Enter Password"
             required>
      <button type="submit" name="log_submit">Login</button>
   <p class="signin-link">
      New User? <a href="signup.php">Sign Up</a>
    </p>
    </form>
    <br>
    <a href="mailto:admin@lorportal.com" class="contact-btn">
    Contact Admin
</a>
</div>
  <script src="script.js"></script>
</body>
</html>
