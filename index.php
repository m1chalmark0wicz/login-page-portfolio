<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login Page</title>
</head>
<body>

<div class="bg">
    <div class="dot"></div>
    <div class="dot"></div>
    <div class="dot"></div>
</div>


<form method="POST" action="login.php">

    <div class="icon-container">
        <div class="icon"></div>
    </div>

    
<?php
if (isset($_GET['error'])) {
    echo '<div class="error">Invalid login or password!</div>';
}
if (isset($_GET['success'])) {
    echo '<div class="success">Registration successful! Please log in.</div>';
}
?>

    <div class="container">
        <input type="text" id="username" name="login" placeholder=" " autocomplete="off">
        <label for="username">Username</label>
    </div>

    <div class="container">
        <input type="password" id="password" name="password" placeholder=" ">
        <label for="password">Password</label>
    </div>

    <div class="container">
        <div class="spacer"></div>
    </div>

    <div class="container">
        <input type="button" value="Register" onclick="window.location.href='register.php'">
    </div>

    <div class="container">
        <button type="submit">Login</button>
    </div>

</form>

</body>
</html>