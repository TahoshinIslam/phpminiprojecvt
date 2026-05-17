<?php
session_start();
require_once __DIR__ . '/flash.php';

unset($_SESSION['user_id'], $_SESSION['name'], $_SESSION['email'], $_SESSION['role']);
flash_set('primary', 'You have been logged out.');

header('Location: ../index.php?page=login');
