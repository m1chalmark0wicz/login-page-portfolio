<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="2;url=dashboard.php">
    <title>Redirecting...</title>
</head>
<body>

<p>You will be redirected shortly... If not, click <a href="dashboard.php"> here</a>.</p>

</body>
</html>

