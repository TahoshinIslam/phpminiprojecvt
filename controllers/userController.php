<?php
require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/../db/upload.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/flash.php';
require_admin();

$user = new User($conn);
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $dob      = $_POST['dob'] ?? null ?: null;
    $pic      = handle_upload('pic');
    if ($name && $email && $password) {
        $user->create($name, $email, $password, $dob, $pic);
        flash_set('success', 'User created successfully.');
    } else {
        flash_set('danger', 'Name, email and password are required.');
    }
    header('Location: ../index.php?page=viewUser');
    exit;
}

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $id      = (int) $_POST['id'];
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $dob     = trim($_POST['dob'] ?? '') ?: null;
    $password = trim($_POST['password'] ?? '');
    $pic     = handle_upload('pic');
    $picFinal = $pic ?: null;

    if ($name && $email) {
        $user->update(
            $id,
            $name,
            $email,
            $dob,
            $picFinal,
            $password !== '' ? $password : null
        );
        flash_set('warning', 'User updated successfully.');
    } else {
        flash_set('danger', 'Name and email are required.');
    }
    header('Location: ../index.php?page=viewUser');
    exit;
}

if ($action === 'delete' && !empty($_GET['id'])) {
    $user->delete((int) $_GET['id']);
    flash_set('danger', 'User deleted successfully.');
    header('Location: ../index.php?page=viewUser');
    exit;
}

header('Location: ../index.php?page=viewUser');
