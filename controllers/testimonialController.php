<?php
require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/../db/upload.php';
require_once __DIR__ . '/../models/Testimonial.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/flash.php';
require_login();

$testimonial = new Testimonial($conn);
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $author      = trim($_POST['author'] ?? '');
    $designation = trim($_POST['designation'] ?? '') ?: null;
    $message     = trim($_POST['message'] ?? '');
    $photo       = handle_upload('photo');
    if ($author && $message) {
        $testimonial->create($author, $designation, $message, $photo);
        flash_set('success', 'Testimonial created successfully.');
    } else {
        flash_set('danger', 'Author and message are required.');
    }
    header('Location: ../index.php?page=viewTestimonial');
    exit;
}

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $id          = (int) $_POST['id'];
    $author      = trim($_POST['author'] ?? '');
    $designation = trim($_POST['designation'] ?? '') ?: null;
    $message     = trim($_POST['message'] ?? '');
    $photo       = handle_upload('photo');

    if ($author && $message) {
        $testimonial->update($id, $author, $designation, $message, $photo);
        flash_set('warning', 'Testimonial updated successfully.');
    } else {
        flash_set('danger', 'Author and message are required.');
    }
    header('Location: ../index.php?page=viewTestimonial');
    exit;
}

if ($action === 'delete' && !empty($_GET['id'])) {
    $testimonial->delete((int) $_GET['id']);
    flash_set('danger', 'Testimonial deleted successfully.');
    header('Location: ../index.php?page=viewTestimonial');
    exit;
}

header('Location: ../index.php?page=viewTestimonial');
