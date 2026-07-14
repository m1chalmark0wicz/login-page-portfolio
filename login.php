<?php
session_start();

$conn = new mysqli("sql210.infinityfree.com", "if0_42406451", "GhgiHvgMACH79R", "if0_42406451_database1");

$login = $_POST["login"] ?? '';
$password = $_POST["password"] ?? '';

$stmt = $conn->prepare("SELECT * FROM users WHERE login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($user && password_verify($password, $user["password"])){
    $_SESSION["login"] = $user["login"];
    $_SESSION["user_id"] = $user["id"];

    header("Location: redirect.php");
    exit();
}
else{
    header("Location: index.php?error=1");
    exit();
}

?>