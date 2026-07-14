<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$conn = new mysqli("localhost", "user", "12345", "database1");

$login = trim($_POST["login"] ?? '');
$password = $_POST["password"] ?? '';
$confirm_password = $_POST["confirm_password"] ?? '';

if ($login === '') {
    header("Location: register.php?error=3");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM users WHERE login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    header("Location: register.php?error=1");
    exit();
}

if($password !== $confirm_password){
    header("Location: register.php?error=2");
    exit();
}

if ($password === '') {
    header("Location: register.php?error=4");
    exit();
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (login, password) VALUES (?, ?)");
$stmt->bind_param("ss", $login, $hashed_password);
$stmt->execute();

header("Location: index.php?success=1");
exit();