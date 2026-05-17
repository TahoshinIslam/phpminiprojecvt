<?php
require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/../db/upload.php';
require_once __DIR__ . '/../models/Blog.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/flash.php';
require_login();

$blog = new Blog($conn);
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image   = handle_upload('image');
    if ($title && $content) {
        $blog->create($title, $content, $image);
        flash_set('success', 'Blog created successfully.');
    } else {
        flash_set('danger', 'Title and content are required.');
    }
    header('Location: ../index.php?page=viewBlog');
    exit;
}

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $id      = (int) $_POST['id'];
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image   = handle_upload('image');

    if ($title && $content) {
        $blog->update($id, $title, $content, $image);
        flash_set('warning', 'Blog updated successfully.');
    } else {
        flash_set('danger', 'Title and content are required.');
    }
    header('Location: ../index.php?page=viewBlog');
    exit;
}

if ($action === 'delete' && !empty($_GET['id'])) {
    $blog->delete((int) $_GET['id']);
    flash_set('danger', 'Blog deleted successfully.');
    header('Location: ../index.php?page=viewBlog');
    exit;
}

header('Location: ../index.php?page=viewBlog');
