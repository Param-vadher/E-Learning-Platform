<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Redirect to user login if not logged in
function requireUserLogin() {
    if (!isUserLoggedIn()) {
        header("Location: " . SITE_URL . "user/login.php");
        exit();
    }
}

// Redirect to admin login if not logged in
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: " . SITE_URL . "admin/login.php");
        exit();
    }
}

// Prevent logged-in users from accessing login/register pages
function redirectIfLoggedIn() {
    if (isUserLoggedIn()) {
        header("Location: " . SITE_URL . "user/dashboard.php");
        exit();
    }
}

// Prevent logged-in admins from accessing login page
function redirectIfAdminLoggedIn() {
    if (isAdminLoggedIn()) {
        header("Location: " . SITE_URL . "admin/dashboard.php");
        exit();
    }
}
?>
