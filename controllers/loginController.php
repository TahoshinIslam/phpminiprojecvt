<?php
session_start();
require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/flash.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=login');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$userModel = new User($conn);
$row = $userModel->findByEmail($email);

if ($row && password_verify($password, $row['password'])) {
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['name']    = $row['name'];
    $_SESSION['email']   = $row['email'];
    $_SESSION['role']    = $row['role'];
    flash_set('success', 'Welcome back, ' . $row['name'] . '!');
    header('Location: ../index.php?page=dashboard');
    exit;
}

header('Location: ../index.php?page=login&error=1');
