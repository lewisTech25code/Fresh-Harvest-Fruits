<?php
session_start();
require_once __DIR__ . '/../config.php';
mysqli_set_charset($conn, 'utf8mb4');

function db_connect() {
    global $conn;
    return $conn;
}

function escape($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return !empty($_SESSION['user']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}
