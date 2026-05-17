<?php
require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/../db/upload.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/flash.php';
require_login();

$project = new Project($conn);
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $client      = trim($_POST['client'] ?? '') ?: null;
    $description = trim($_POST['description'] ?? '') ?: null;
    $image       = handle_upload('image');
    if ($name) {
        $project->create($name, $client, $description, $image);
        flash_set('success', 'Project created successfully.');
    } else {
        flash_set('danger', 'Project name is required.');
    }
    header('Location: ../index.php?page=viewProject');
    exit;
}

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $id          = (int) $_POST['id'];
    $name        = trim($_POST['name'] ?? '');
    $client      = trim($_POST['client'] ?? '') ?: null;
    $description = trim($_POST['description'] ?? '') ?: null;
    $image       = handle_upload('image');

    if ($name) {
        $project->update($id, $name, $client, $description, $image);
        flash_set('warning', 'Project updated successfully.');
    } else {
        flash_set('danger', 'Project name is required.');
    }
    header('Location: ../index.php?page=viewProject');
    exit;
}

if ($action === 'delete' && !empty($_GET['id'])) {
    $project->delete((int) $_GET['id']);
    flash_set('danger', 'Project deleted successfully.');
    header('Location: ../index.php?page=viewProject');
    exit;
}

header('Location: ../index.php?page=viewProject');
