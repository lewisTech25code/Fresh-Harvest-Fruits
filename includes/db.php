<?php

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';

// Set database charset
mysqli_set_charset($conn, 'utf8mb4');

// Return database connection
function db_connect() {
    global $conn;
    return $conn;
}

// Escape output safely
function escape($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user']);
}
function is_admin() {
    return isset($_SESSION['user']) &&
           isset($_SESSION['user']['role']) &&
           $_SESSION['user']['role'] === 'admin';
}

// Get current logged-in user
function current_user() {
    return $_SESSION['user'] ?? null;
}