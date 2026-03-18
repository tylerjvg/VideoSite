<?php
session_start();
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        die("Please fill both fields.");
    }

    $pdo  = getPDO();
    $stmt = $pdo->prepare("
        SELECT user_id, username, password, isAdmin
          FROM users
         WHERE username = ?
    ");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['isAdmin']  = (bool)$user['isAdmin'];

        if ($user['isAdmin']) {
            header('Location: ../pages/admin_dashboard.php');
        } else {
            header('Location: ../pages/home.php');
        }
        exit;
    } else {
        echo "Invalid username or password.";
    }
}
