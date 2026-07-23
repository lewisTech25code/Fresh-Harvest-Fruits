<?php

// Generates (or reuses) a CSRF token for the current session
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Outputs a hidden input field to drop straight into a <form>
function csrf_field() {
    $token = csrf_token();
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

// Verifies the token submitted in $_POST against the session token
function csrf_verify() {
    $submitted = $_POST['csrf_token'] ?? '';
    $valid = !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $submitted);

    // Rotate the token after every check (used or not) so replay attempts fail
    unset($_SESSION['csrf_token']);

    return $valid;
}