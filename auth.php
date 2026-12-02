<?php
// Put this at the very top of every protected page: require_once 'auth.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If not logged in, redirect to the login form
function require_login() {
    if (empty($_SESSION['user_id'])) {
        header("Location: loginform.php");
        exit();
    }
}

// Escape output to prevent XSS
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// CSRF token (for delete/update forms)
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check($token) {
    return !empty($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}
