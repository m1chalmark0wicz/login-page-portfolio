<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Register</title>
</head>
<body>
    <form method="POST" action="register_process.php">
    
    <div class="container" style="text-align: center; font-size: 24px; margin-bottom: 20px;">
        Register a new account
    </div>

    <?php
    if (isset($_GET['error'])) {
        if ($_GET['error'] === '1') {
            echo '<div class="error">Username already exists!</div>';
        } 
        elseif ($_GET['error'] === '2') {
            echo '<div class="error">Passwords do not match!</div>';
        }
        elseif ($_GET['error'] === '3') {
            echo '<div class="error">Username cannot be empty!</div>';
        }
        elseif ($_GET['error'] === '4') {
            echo '<div class="error">Password cannot be empty!</div>';
        }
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
        <input type="password" id="confirm_password" name="confirm_password" placeholder=" ">
        <label for="confirm_password">Confirm Password</label>
    </div>

    <div class="container">
        <input type="submit" value="Register">
    </div>

    </form>
</body>
</html>