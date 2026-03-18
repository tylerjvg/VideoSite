<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: ../pages/login.html');
    exit;
}
