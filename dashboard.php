<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  
  <title>Document</title>
</head>
<body>
  <h1>Dashboard</h1>

  <p>Welcome, <?= htmlspecialchars($_SESSION['login']) ?>!</p>

  <p>
  This dashboard is for demonstration purposes.
  The main goal of this project was to implement
  a secure authentication system using PHP and MySQL.
  </p>

  <p><a href="logout.php">Logout</a></p>
</body>
</html>
