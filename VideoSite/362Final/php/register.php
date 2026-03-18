<?php
session_start();
require_once __DIR__ . '/db.php';

$username   = trim($_POST['username'] ?? '');
$email      = trim($_POST['email'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$last_name  = trim($_POST['last_name'] ?? '');
$password   = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email.");
}
if (strlen($password) < 6) {
    die("Password must be at least 6 characters.");
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$pdo = getPDO();
$stmt = $pdo->prepare("
    INSERT INTO users
      (username, email, first_name, last_name, password, isAdmin)
    VALUES (?, ?, ?, ?, ?, 0)
");
$stmt->execute([
    $username,
    $email,
    $first_name,
    $last_name,
    $hashed_password
]);

header("Location: ../pages/login.html");
exit;
